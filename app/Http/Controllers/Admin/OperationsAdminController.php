<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\CateringInquiry;
use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OperationsAdminController extends Controller
{
    public function reservations(Request $request): View
    {
        $view = in_array($request->query('view'), ['upcoming', 'past', 'all'], true) ? $request->query('view') : 'upcoming';

        $query = Reservation::query();
        if ($view === 'upcoming') {
            $query->whereDate('reservation_date', '>=', today());
        } elseif ($view === 'past') {
            $query->whereDate('reservation_date', '<', today());
        }

        $dir = $view === 'upcoming' ? 'asc' : 'desc';
        $rows = $query->orderBy('reservation_date', $dir)->orderBy('reservation_time', $dir)->limit(300)->get();
        $today = (int) Reservation::whereDate('reservation_date', today())->where('status', 'Approved')->sum('guests');

        return view('admin.reservations', compact('view', 'rows', 'today'));
    }

    public function handleReservations(Request $request): RedirectResponse
    {
        $view = in_array($request->input('view'), ['upcoming', 'past', 'all'], true) ? $request->input('view') : 'upcoming';
        $id = (int) $request->input('reservation_id', 0);
        $status = (string) $request->input('status', '');

        if ($request->input('action') === 'delete') {
            Reservation::where('id', $id)->delete();

            return redirect()->route('admin.reservations', ['view' => $view])->with('success', 'Reservation deleted.');
        }

        if (in_array($status, ['Approved', 'Rejected', 'Pending'], true)) {
            Reservation::where('id', $id)->update(['status' => $status]);

            return redirect()->route('admin.reservations', ['view' => $view])->with('success', 'Reservation marked as ' . $status . '.');
        }

        return redirect()->route('admin.reservations', ['view' => $view]);
    }

    public function catering(Request $request): View
    {
        $statuses = ['New', 'Contacted', 'Closed'];
        $filter = in_array($request->query('status'), $statuses, true) ? $request->query('status') : '';

        $query = CateringInquiry::orderByDesc('created_at');
        if ($filter !== '') {
            $query->where('status', $filter);
        }
        $rows = $query->limit(200)->get();
        $counts = CateringInquiry::selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status')->all();

        return view('admin.catering', compact('statuses', 'filter', 'rows', 'counts'));
    }

    public function handleCatering(Request $request): RedirectResponse
    {
        $statuses = ['New', 'Contacted', 'Closed'];
        $filter = in_array($request->input('filter'), $statuses, true) ? $request->input('filter') : '';
        $id = (int) $request->input('id', 0);
        $params = $filter ? ['status' => $filter] : [];

        if ($request->input('action') === 'delete') {
            CateringInquiry::where('id', $id)->delete();

            return redirect()->route('admin.catering', $params)->with('success', 'Enquiry deleted.');
        }

        $status = (string) $request->input('status', '');
        if (in_array($status, $statuses, true)) {
            CateringInquiry::where('id', $id)->update(['status' => $status]);

            return redirect()->route('admin.catering', $params)->with('success', 'Enquiry marked as ' . $status . '.');
        }

        return redirect()->route('admin.catering', $params);
    }

    public function customers(): View
    {
        $rows = DB::table('users as u')
            ->leftJoin('orders as o', 'o.user_id', '=', 'u.id')
            ->groupBy('u.id', 'u.full_name', 'u.email', 'u.phone', 'u.address', 'u.created_at')
            ->orderByDesc('u.created_at')
            ->get([
                'u.id', 'u.full_name', 'u.email', 'u.phone', 'u.address', 'u.created_at',
                DB::raw('COUNT(o.id) as orders'),
                DB::raw("COALESCE(SUM(CASE WHEN o.status <> 'Cancelled' THEN o.total END), 0) as spent"),
                DB::raw('MAX(o.created_at) as last_order'),
            ]);

        return view('admin.customers', compact('rows'));
    }

    public function settings(): View
    {
        $fields = $this->settingFields();
        $admins = Admin::orderBy('id')->get(['id', 'username', 'full_name', 'role', 'last_login']);

        return view('admin.settings', compact('fields', 'admins'));
    }

    public function handleSettings(Request $request): RedirectResponse
    {
        $form = $request->input('form', '');
        $fields = $this->settingFields();

        if ($form === 'site') {
            if (session('admin_role') !== 'super_admin') {
                return redirect()->route('admin.settings')->with('error', 'Only the Super Admin can change website settings.');
            }
            foreach ($fields as $key => $f) {
                $val = mb_substr(trim((string) $request->input($key, '')), 0, 500);
                if ($f[1] === 'number') {
                    $val = (string) max(0, (int) $val);
                }
                Setting::updateOrCreate(['setting_key' => $key], ['setting_value' => $val]);
            }
            Cache::forget('zaayka.settings');

            return redirect()->route('admin.settings')->with('success', 'Website settings saved.');
        }

        if ($form === 'password') {
            $admin = Admin::find(session('admin_id'));
            $new = (string) $request->input('new_password', '');
            if (!$admin || !password_verify((string) $request->input('current_password', ''), $admin->password_hash)) {
                return redirect()->route('admin.settings')->with('error', 'Current password is incorrect.');
            }
            if (strlen($new) < 8) {
                return redirect()->route('admin.settings')->with('error', 'New password must be at least 8 characters.');
            }
            if ($new !== (string) $request->input('confirm_password', '')) {
                return redirect()->route('admin.settings')->with('error', 'New passwords do not match.');
            }
            $admin->update(['password_hash' => password_hash($new, PASSWORD_DEFAULT)]);

            return redirect()->route('admin.settings')->with('success', 'Your password has been changed.');
        }

        if ($form === 'add_admin' && session('admin_role') === 'super_admin') {
            $u = mb_substr(trim((string) $request->input('username', '')), 0, 50);
            $n = mb_substr(trim((string) $request->input('full_name', '')), 0, 100);
            $p = (string) $request->input('password', '');
            $r = $request->input('role') === 'super_admin' ? 'super_admin' : 'manager';

            if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $u) || $n === '' || strlen($p) < 8) {
                return redirect()->route('admin.settings')->with('error', 'Username (3+ letters/numbers), name and an 8+ character password are required.');
            }

            try {
                Admin::create([
                    'username' => $u,
                    'password_hash' => password_hash($p, PASSWORD_DEFAULT),
                    'full_name' => $n,
                    'role' => $r,
                ]);

                return redirect()->route('admin.settings')->with('success', 'Staff account "' . $u . '" created.');
            } catch (\Throwable $e) {
                return redirect()->route('admin.settings')->with('error', 'That username is already taken.');
            }
        }

        if ($form === 'delete_admin' && session('admin_role') === 'super_admin') {
            $id = (int) $request->input('id', 0);
            if ($id === (int) session('admin_id')) {
                return redirect()->route('admin.settings')->with('error', 'You cannot delete your own account.');
            }
            Admin::where('id', $id)->delete();

            return redirect()->route('admin.settings')->with('success', 'Staff account removed.');
        }

        return redirect()->route('admin.settings');
    }

    private function settingFields(): array
    {
        return [
            'phone' => ['Phone Number', 'text', 'Shown in the header, footer and contact page'],
            'whatsapp' => ['WhatsApp Number', 'text', 'International format without + (e.g. 923001234567)'],
            'email' => ['Email Address', 'email', ''],
            'address' => ['Main Address', 'text', ''],
            'opening_hours' => ['Opening Hours', 'text', ''],
            'delivery_charge' => ['Delivery Charge (PKR)', 'number', ''],
            'free_delivery_min' => ['Free Delivery Above (PKR)', 'number', 'Set 0 to always charge delivery'],
            'facebook' => ['Facebook Page Link', 'url', ''],
            'instagram' => ['Instagram Link', 'url', ''],
            'announcement' => ['Top Announcement Bar', 'text', 'Leave empty to hide the bar'],
        ];
    }
}
