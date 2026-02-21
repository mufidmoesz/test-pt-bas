<?php

namespace App\Http\Controllers;

use App\Jobs\SendLoyalCustomerPromotionEmail;
use App\Jobs\SendNewCustomerWelcomeEmail;
use App\Services\TelegramService;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index()
    {
        return view('customers.index');
    }

    public function data(Request $request): JsonResponse
    {
        $columns = ['user_id', 'name', 'email', 'status'];

        $length = (int) $request->input('length', 10);
        $start = (int) $request->input('start', 0);
        $searchValue = $request->input('search.value');

        $baseQuery = Customer::query();
        $recordsTotal = (clone $baseQuery)->count();

        $filteredQuery = clone $baseQuery;

        if (! empty($searchValue)) {
            $filteredQuery->where(function ($query) use ($searchValue) {
                $query->where('user_id', 'like', '%' . $searchValue . '%')
                    ->orWhere('name', 'like', '%' . $searchValue . '%')
                    ->orWhere('email', 'like', '%' . $searchValue . '%')
                    ->orWhere('status', 'like', '%' . $searchValue . '%');
            });
        }

        $recordsFiltered = (clone $filteredQuery)->count();

        $orderColumnIndex = (int) $request->input('order.0.column', 0);
        $orderColumn = $columns[$orderColumnIndex] ?? 'user_id';
        $orderDirection = $request->input('order.0.dir', 'asc') === 'desc' ? 'desc' : 'asc';

        if ($length === -1) {
            $length = $recordsFiltered ?: $recordsTotal;
        }

        $customers = $filteredQuery
            ->orderBy($orderColumn, $orderDirection)
            ->skip($start)
            ->take($length)
            ->get();

        $data = $customers->map(function (Customer $customer) {
            $statusBadge = sprintf(
                '<span class="badge bg-%s">%s</span>',
                $customer->status === 'LOYAL CUSTOMER' ? 'success' : 'secondary',
                e($customer->status)
            );

            return [
                'user_id' => $customer->user_id,
                'name' => e($customer->name),
                'email' => e($customer->email),
                'status' => $statusBadge,
                'actions' => sprintf(
                    '<div class="d-flex gap-2">
                        <button class="btn btn-sm btn-primary edit-customer" data-id="%1$s">Edit</button>
                        <button class="btn btn-sm btn-danger delete-customer" data-id="%1$s">Delete</button>
                    </div>',
                    e($customer->user_id)
                ),
            ];
        })->values();

        return response()->json([
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function statusStats(): JsonResponse
    {
        $total = Customer::count();

        $counts = Customer::query()
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $statuses = collect(['NEW CUSTOMER', 'LOYAL CUSTOMER'])->map(function ($status) use ($counts) {
            $count = $counts->get($status)->count ?? 0;
            return [
                'status' => $status,
                'count' => $count,
            ];
        });

        $stats = $statuses->map(function ($item) use ($total) {
            $percentage = $total > 0 ? round(($item['count'] / $total) * 100, 1) : 0;
            return [
                ...$item,
                'percentage' => $percentage,
            ];
        });

        return response()->json([
            'total' => $total,
            'data' => $stats,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validateCustomer($request);

        $customer = Customer::create($data);

        SendNewCustomerWelcomeEmail::dispatch($customer);

        TelegramService::sendMessage("
            <b>🆕 New Customer Added</b>

            Name: {$customer->name}
            Email: {$customer->email}
            Status: {$customer->status}
        ");

        return response()->json([
            'message' => 'Customer created successfully.',
            'data' => $customer,
        ], 201);
    }

    public function show(Customer $customer): JsonResponse
    {
        return response()->json([
            'data' => $customer,
        ]);
    }

    public function update(Request $request, Customer $customer): JsonResponse
    {
        $data = $this->validateCustomer($request, $customer->user_id, true);
        $previousStatus = $customer->status;

        $customer->update($data);

        if (
            $previousStatus !== 'LOYAL CUSTOMER' &&
            $customer->status === 'LOYAL CUSTOMER'
        ) {
            SendLoyalCustomerPromotionEmail::dispatch($customer);
             TelegramService::sendMessage(
                "<b>🎉 Customer Status Upgraded</b>

                Name: {$customer->name}
                Email: {$customer->email}
                Old Status: NEW CUSTOMER
                New Status: LOYAL CUSTOMER"
            );
        }

        return response()->json([
            'message' => 'Customer updated successfully.',
            'data' => $customer,
        ]);
    }

    public function destroy(Customer $customer): JsonResponse
    {
        $customer->delete();

        return response()->json([
            'message' => 'Customer deleted successfully.',
        ]);
    }

    protected function validateCustomer(Request $request, ?string $userId = null, bool $includeStatus = false): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('customers', 'email')->ignore($userId, 'user_id'),
            ],
        ];

        if ($includeStatus) {
            $rules['status'] = ['required', Rule::in(['NEW CUSTOMER', 'LOYAL CUSTOMER'])];
        }

        $data = $request->validate($rules);

        if (! $includeStatus) {
            $data['status'] = 'NEW CUSTOMER';
        }

        return $data;
    }
}
