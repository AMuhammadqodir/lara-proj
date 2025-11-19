<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Products;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']); // agar admin middleware qo‘shilgan bo‘lsa
    }

    public function index()
    {
        return view('admin.dashboard');
    }

    public function profile()
    {
         $user = Auth::user();
        return view('admin.profile.index', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:15',
            'address' => 'required|string|max:325',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;

        if ($request->hasFile('image')) {
            // eski rasmni o'chirish optional
            if($user->image && file_exists(public_path('uploads/images/'.$user->image))){
                unlink(public_path('uploads/images/'.$user->image));
            }
        
            $imageName = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/images'), $imageName);
            $user->image = $imageName; // faqat yangi rasm bo‘lsa yangilanadi
        }
       
        $user->save();

        return redirect()->back()->with('success', 'Профиль успешно обновлен!');
    }

    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function createUser()
    {
        return view('admin.create_user');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'required|string|max:15',
            'address' => 'required|string|max:325',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'role'=>'required|in:admin,user'
        ]);
        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/images'), $imageName);
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'image' => $imageName,
            'role'=>$request->role,
        ]);

        return redirect()->route('admin.users')->with('success','User created.');
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit_user', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'phone' => 'required|string|max:15',
            'address' => 'required|string|max:325',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'role'=>'required|in:admin,user'
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->role = $request->role;

        if ($request->hasFile('image')) {
            // eski rasmni o'chirish optional
            if($user->image && file_exists(public_path('uploads/images/'.$user->image))){
                unlink(public_path('uploads/images/'.$user->image));
            }
        
            $imageName = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/images'), $imageName);
            $user->image = $imageName; // faqat yangi rasm bo‘lsa yangilanadi
        }

        $user->save();

        return redirect()->route('admin.users')->with('success','User updated.');
    }


    public function destroyUser($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('admin.users')->with('success','User deleted.');
    }

    // Products CRUD
    public function products()
    {
        $products = Products::with('category')->get();
        return view('admin.products', compact('products'));
    }

    public function createProduct()
    {
        return view('admin.create_product');
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'price'=>'required|numeric',
            'stock'=>'required|integer'
        ]);

        Products::create($request->all());

        return redirect()->route('admin.products')->with('success','Product created.');
    }

    public function editProduct($id)
    {
        $product = Products::findOrFail($id);
        return view('admin.edit_product', compact('product'));
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Products::findOrFail($id);

        $request->validate([
            'name'=>'required|string|max:255',
            'price'=>'required|numeric',
            'stock'=>'required|integer'
        ]);

        $product->update($request->all());

        return redirect()->route('admin.products')->with('success','Product updated.');
    }

    public function destroyProduct($id)
    {
        Products::findOrFail($id)->delete();
        return redirect()->route('admin.products')->with('success','Product deleted.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

}
