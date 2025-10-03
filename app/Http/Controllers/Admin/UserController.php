<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('query');
        $data = User::search($query)->paginate(10);
        if ($request->ajax()) {
            return response()->json(['data' => $data->items()]);
        }

        return view('admin.users.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create',get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|exists:roles,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);


    $roleName = Role::where('id', $request->role)->value('name');
    if (!$roleName) {
        return back()->withErrors(['role' => 'Invalid role selected.']);
    }
    $user->assignRole($roleName);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully!');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $roles = Role::all();
        $users = User::find($id);
        return view('admin.users.edit', get_defined_vars());
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required",
            'role_id' => 'required',
        ]);



        $roleName = Role::where('id', $request->role_id)->value('name');
        $user = User::findOrFail($id);
        if (!$roleName) {
            return back()->withErrors(['role_id' => 'Invalid role selected.']);
        }
        $data = $request->all();
        $data['role'] = $roleName;
        $user->update($data);
        $user->syncRoles([$roleName]);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the courses by ID
            $course = User::findOrFail($id);

            // Delete the courses
            $course->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'users deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the certifiadmin.users.',
            ], 500);
        }
    }

    public function loginAs(User $user)
{
    // Check if the logged-in user is a super admin or admin
    if (!auth()->user()->can('login_as_user')) {
        return redirect()->route('admin.users.index')->with('error', 'Unauthorized');
    }

    // Store the original super admin user ID in the session so they can switch back later
    Session::put('original_admin_id', auth()->id());

    // Log the admin out of their session (optional step to make sure there's no cross-session data)
    // Auth::logout();

    // Log in the impersonated user in the current session
    Auth::login($user);

    // Redirect to the impersonated user's dashboard or any page you want
    return redirect()->route('user.dashboard');  // Adjust this to the user's dashboard route
}

public function endImpersonation()
{

    if (Session::has('original_admin_id')) {
        $adminId = Session::get('original_admin_id');


        $admin = User::find($adminId);
        Auth::login($admin);

        Session::forget('original_admin_id');

        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('admin.users.index');
}

}
