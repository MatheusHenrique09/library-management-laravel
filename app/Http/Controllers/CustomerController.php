<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:100']]);
        $search = trim($filters['search'] ?? '');

        $customers = Customer::search($search)
            ->withCount(['loans as active_loans_count' => fn ($q) => $q->whereNull('returned_at')])
            ->orderBy('name')->orderBy('id')
            ->paginate(10)->withQueryString();

        return view('customers.index', compact('customers', 'search'));
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(CustomerRequest $request): RedirectResponse
    {
        Customer::create($request->validated());

        return redirect()->route('customers.index')->with('success', 'Cliente cadastrado com sucesso!');
    }

    public function show(Customer $customer): View
    {
        $loans = $customer->loans()->with('book')->latest('loaned_at')->latest('id')->paginate(10);

        return view('customers.show', compact('customer', 'loans'));
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(CustomerRequest $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validated());

        return redirect()->route('customers.index')->with('success', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Request $request, Customer $customer): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        if ($customer->loans()->exists()) {
            return back()->withErrors(['customer' => 'Este cliente possui histórico de empréstimos e não pode ser excluído.']);
        }

        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Cliente removido com sucesso!');
    }
}
