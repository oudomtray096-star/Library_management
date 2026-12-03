<?php

namespace App\Http\Controllers;


use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    // 1. Display all members with search and pagination
    public function index(Request $request)
    {
        $query = Member::query();

        // Search by member name or code
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $members = $query->orderBy('code')
                         ->paginate(10)
                         ->withQueryString();

        $totalMembers = Member::count();

        return view('members.index', compact(
            'members',
            'totalMembers'
        ));
    }

    // 2. Show form to create a new member
    public function create()
    {
        return view('members.create');
    }

    // 3. Store a new member
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:members,code',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

         // Automatically record the joining date
        $validated['joined_at'] = now();

        Member::create($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Member added successfully!');
    }

    // 4. Display one member
    public function show(Member $member)
    {
        return view('members.show', compact('member'));
    }

    // 5. Show edit form
    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    // 6. Update member information
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:members,code,' . $member->id,
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $member->update($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Member updated successfully!');
    }

    // 7. Delete member
    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', 'Member deleted successfully!');
    }
}
