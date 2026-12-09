<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    /**
     * Display customers with search and pagination.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $query = DB::table('customers');

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $totalCustomers = DB::table('customers')->count();

        $customers = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('customers.index', compact(
            'customers',
            'totalCustomers',
            'search'
        ));
    }

    /**
     * Display the customer registration form.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Register a new customer.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:255',
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
            ],
        ]);

        DB::table('customers')->insert([
            'name' => trim($data['name']),

            'phone' => isset($data['phone']) && trim($data['phone']) !== ''
                ? trim($data['phone'])
                : null,

            'email' => isset($data['email']) && trim($data['email']) !== ''
                ? trim($data['email'])
                : null,

            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer registered successfully.');
    }
}
