<?php
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
public function index()
{
    $users = User::latest()->paginate(5);
    return view('admin.user.index', compact('users'));
}

public function destroy(User $user)
{
    $user->delete();
    return back()->with('success','User berhasil dihapus');
}
