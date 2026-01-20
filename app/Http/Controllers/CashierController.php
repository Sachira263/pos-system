<?php

namespace App\Http\Controllers;

use App\Models\CashMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CashierController extends Controller
{
    // Helper to ensure a valid user ID exists for the database constraint
    private function getUserId()
    {
        if (Auth::check()) {
            return Auth::id();
        }

        // If not logged in, try to find an existing user
        $user = DB::table('users')->first();

        if ($user) {
            return $user->id;
        }

        // If no users exist, create a default cashier user to prevent foreign key errors
        return DB::table('users')->insertGetId([
            'name' => 'Default Cashier',
            'email' => 'cashier@pos.system',
            'password' => Hash::make('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // Display the Cashier Management View
    public function cashierManagement()
    {
        // Get movements for current user
        // Note: Remove 'where user_id' if you want a global history
        $userId = $this->getUserId();

        $movements = CashMovement::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate balance directly in DB
        $balance = CashMovement::where('user_id', $userId)
            ->selectRaw('SUM(CASE WHEN type = "in" THEN amount ELSE -amount END) as balance')
            ->value('balance') ?? 0;

        return view('cashier.management', compact('movements', 'balance'));
    }

    // Cash In: Add cash to the drawer
    public function cashIn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        CashMovement::create([
            'user_id' => $this->getUserId(),
            'type' => 'in',
            'amount' => $request->amount,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('message', 'Cash In recorded successfully');
    }

    // Cash Out: Remove cash from the drawer
    public function cashOut(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        CashMovement::create([
            'user_id' => $this->getUserId(),
            'type' => 'out',
            'amount' => $request->amount,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('message', 'Cash Out recorded successfully');
    }
}
