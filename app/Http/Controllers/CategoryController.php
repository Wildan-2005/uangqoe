<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::where('user_id',$request->user()->id)
            ->withCount(['transactions', 'budgets'])->orderBy('type')->orderBy('name')->get();

        return view('categories.index', [
            'grouped' => [
                'pemasukan' => $categories->where('type', 'pemasukan')->values(),
                'pengeluaran' => $categories->where('type', 'pengeluaran')->values(),
                'tabungan' => $categories->where('type', 'tabungan')->values(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['name' => trim((string)$request->input('name'))]);
        $userId =$request->user()->id;

        $validated =$request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->where(fn ($q) =>$q->where('user_id', $userId)->where('type',$request->input('type')))],
            'type' => ['required', 'in:pemasukan,pengeluaran,tabungan'],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori dengan nama dan jenis tersebut sudah ada.',
            'color.regex' => 'Format warna harus hex seperti #10b981.',
        ]);

        Category::create(['user_id' => $userId, 'name' =>$validated['name'], 'type' => $validated['type'], 'color' => strtolower($validated['color'])]);
        return redirect()->route('categories.index')->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function update(Request $request, Category$category): RedirectResponse
    {
        abort_if((int) $category->user_id !== (int) $request->user()->id, 403);
        $request->merge(['name' => trim((string)$request->input('name'))]);
        $userId =$request->user()->id;

        $validated =$request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)->where(fn ($q) =>$q->where('user_id', $userId)->where('type',$request->input('type')))],
            'type' => ['required', 'in:pemasukan,pengeluaran,tabungan'],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori dengan nama dan jenis tersebut sudah ada.',
            'color.regex' => 'Format warna harus hex seperti #10b981.',
        ]);

        if ($validated['type'] !== $category->type &&$category->transactions()->exists()) {
            return redirect()->route('categories.index')->with('error', 'Jenis kategori tidak dapat diubah karena sudah memiliki transaksi.');
        }
        if ($validated['type'] === 'pemasukan' &&$category->budgets()->exists()) {
            return redirect()->route('categories.index')->with('error', 'Kategori tidak dapat diubah menjadi pemasukan karena sudah dipakai pada anggaran.');
        }

        $category->update(['name' =>$validated['name'], 'type' => $validated['type'], 'color' => strtolower($validated['color'])]);
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, Category$category): RedirectResponse
    {
        abort_if((int) $category->user_id !== (int) $request->user()->id, 403);
        $txCount =$category->transactions()->count();
        if ($txCount > 0) {
            return redirect()->route('categories.index')->with('error', 'Kategori "'.$category->name.'" tidak dapat dihapus karena masih digunakan oleh '.$txCount.' transaksi.');
        }

        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}