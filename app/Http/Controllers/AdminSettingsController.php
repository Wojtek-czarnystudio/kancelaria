<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Dzial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use App\Models\Role as NewRole;
use App\Models\SalesCommissionLevel;

class AdminSettingsController extends Controller
{
    private const SALES_DEPARTMENT_ID = 1;

    public function index()
    {
        return view('admin.settings.index');
    }

    ////////////////////
    //
    // Role uzytkownikow
    //
    ////////////////////

    public function roleIndex()
    {
        $dzialy = Dzial::all();
        $roles = NewRole::query()
            ->leftJoin('dzials', 'roles.dzial_id', '=', 'dzials.id')
            ->select('roles.*', 'dzials.dzial as dzial_name')
            ->orderBy('dzial_name')
            ->orderBy('roles.name')
            ->get();

        return view('admin.settings.role.index')->with([
            'dzialy' => $dzialy,
            'roles' => $roles,
        ]);
    }

    public function roleCreate()
    {
        return view('admin.settings.role.create');
    }

    public function roleStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'role' => ['required', 'string', 'max:255'],
            'dzial_id' => ['required', 'exists:dzials,id'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            NewRole::create([
                'name' => $request->role,
                'dzial_id' => $request->dzial_id,
                'guard_name' => 'web',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['role' => $e->getMessage()])
                ->withInput();
        }

        return redirect()->back()->with('status', __('Rola zostala dodana'));
    }

    public function roleEdit($id)
    {
        $roles = NewRole::all();
        $dzialy = Dzial::all();
        $role = NewRole::findOrFail($id);

        return view('admin.settings.role.edit', compact('role', 'roles', 'dzialy'));
    }

    public function roleUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'role' => ['required', 'string', 'max:255'],
            'dzial_id' => ['required', 'exists:dzials,id'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $rola = NewRole::findOrFail($request->rola_id);

            $rola->update([
                'name' => $request->role,
                'dzial_id' => $request->dzial_id,
                'guard_name' => 'web',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['rola' => $e->getMessage()])
                ->withInput();
        }

        return redirect()->route('admin.settings.role.index')
            ->with('status', __('Dane zostaly poprawnie zapisane'));
    }

    ////////////////////
    //
    // Dzialy
    //
    ////////////////////

    public function departmentIndex()
    {
        $dzialy = Dzial::all();

        return view('admin.settings.department.index', compact('dzialy'));
    }

    public function departmentCreate()
    {
        return view('admin.settings.department.create');
    }

    public function departmentStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dzial' => ['required', 'string', 'max:255'],
            'dzial_desc' => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            Dzial::create([
                'dzial' => $request->dzial,
                'dzial_desc' => $request->dzial_desc,
            ]);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['dzial' => $e->getMessage()])
                ->withInput();
        }

        return redirect()->back()->with('status', __('Dzial zostal utworzony'));
    }

    public function departmentEdit($id)
    {
        $department = Dzial::findOrFail($id);
        $dzialy = Dzial::all();

        return view('admin.settings.department.edit', compact('department', 'dzialy'));
    }

    public function departmentUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dzial' => ['required', 'string', 'max:255'],
            'dzial_desc' => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $department = Dzial::findOrFail($request->dzial_id);

            $department->update([
                'dzial' => $request->dzial,
                'dzial_desc' => $request->dzial_desc,
            ]);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['dzial' => $e->getMessage()])
                ->withInput();
        }

        return redirect()->route('admin.settings.department.index')
            ->with('status', __('Dane zostaly poprawnie zapisane'));
    }

    ////////////////////
    //
    //  Dzial handlowy. Drabinka wynagrodzen
    //
    ////////////////////

    public function salesIndex()
    {
        $levels = $this->salesLevelsQuery()
            ->orderByDesc('commission_percent')
            ->get();

        return view('admin.settings.sales.index', compact('levels'));
    }

    public function salesCreate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'position' => ['required', 'string', 'max:255'],
            'commission_percent' => ['required', 'numeric', 'min:0', 'max:100', 'regex:/^\\d{1,3}(\\.\\d{1,2})?$/'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        SalesCommissionLevel::create([
            'dzial_id' => self::SALES_DEPARTMENT_ID,
            'position' => $request->position,
            'commission_percent' => $request->commission_percent,
        ]);

        return redirect()->route('admin.settings.sales.index')
            ->with('status', __('Poziom wynagrodzenia zostal dodany'));
    }

    public function salesEdit($id)
    {
        $level = $this->findSalesLevelOrFail($id);
        $levels = $this->salesLevelsQuery()
            ->orderByDesc('commission_percent')
            ->get();

        return view('admin.settings.sales.edit', compact('level', 'levels'));
    }

    public function salesUpdate(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'position' => ['required', 'string', 'max:255'],
            'commission_percent' => ['required', 'numeric', 'min:0', 'max:100', 'regex:/^\\d{1,3}(\\.\\d{1,2})?$/'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $level = $this->findSalesLevelOrFail($id);

        $level->update([
            'position' => $request->position,
            'commission_percent' => $request->commission_percent,
        ]);

        return redirect()->route('admin.settings.sales.index')
            ->with('status', __('Poziom wynagrodzenia zostal zaktualizowany'));
    }

    public function salesDestroy($id)
    {
        $level = $this->findSalesLevelOrFail($id);
        $level->delete();

        return redirect()->route('admin.settings.sales.index')
            ->with('status', __('Poziom wynagrodzenia zostal usuniety'));
    }

    private function salesLevelsQuery()
    {
        return SalesCommissionLevel::query()->where('dzial_id', self::SALES_DEPARTMENT_ID);
    }

    private function findSalesLevelOrFail($id)
    {
        return $this->salesLevelsQuery()->where('id', $id)->firstOrFail();
    }
}
