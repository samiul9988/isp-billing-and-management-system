<?php

namespace App\Http\Controllers;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Customer;
use App\Models\PopArea;
use App\Models\PopBranch;
use App\Models\Ticket;
use App\Models\TicketAttachment;
use App\Models\TicketComplainType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with([
            'customer', 'complainType', 'pop', 'area', 'assignedTo',
        ]);

        $tab = $request->get('tab', 'all');

        if ($tab === 'pending') {
            $query->where('status', TicketStatus::Pending->value);
        } elseif ($tab === 'completed') {
            $query->where('status', TicketStatus::Completed->value);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_no', 'like', "%{$search}%")
                    ->orWhere('issues', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($q2) use ($search) {
                        $q2->where('username', 'like', "%{$search}%")
                            ->orWhere('fullname', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        $tickets = $query->latest()->paginate(15)->appends($request->query());

        $tabCounts = [
            'all' => Ticket::count(),
            'pending' => Ticket::where('status', TicketStatus::Pending->value)->count(),
            'completed' => Ticket::where('status', TicketStatus::Completed->value)->count(),
        ];

        $statuses = TicketStatus::cases();
        $priorities = TicketPriority::cases();
        $users = User::all();
        $complainTypes = TicketComplainType::where('status', 'active')->get();

        return view('tickets.index', compact(
            'tickets', 'tab', 'tabCounts', 'statuses', 'priorities', 'users', 'complainTypes'
        ));
    }

    public function create()
    {
        $customers = Customer::whereIn('status', ['active', 'inactive'])
            ->select('id', 'username', 'fullname', 'phone')
            ->get();
        $complainTypes = TicketComplainType::where('status', 'active')->get();
        $pops = PopBranch::where('status', 'active')->get();
        $areas = PopArea::where('status', 'active')->get();
        $priorities = TicketPriority::cases();
        $users = User::all();

        return view('tickets.create', compact(
            'customers', 'complainTypes', 'pops', 'areas', 'priorities', 'users'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'complain_type_id' => 'nullable|exists:ticket_complain_types,id',
            'pop_id' => 'nullable|exists:pop_branches,id',
            'area_id' => 'nullable|exists:pop_areas,id',
            'assigned_to' => 'nullable|exists:users,id',
            'priority' => 'required|string',
            'status' => 'required|string',
            'issues' => 'required|string|max:5000',
            'note' => 'nullable|string|max:2000',
            'ticket_for' => 'nullable|string|max:255',
            'attachments' => 'nullable|array',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:10240',
        ]);

        try {
            DB::beginTransaction();

            $lastTicket = Ticket::withTrashed()->latest()->first();
            $nextId = $lastTicket ? $lastTicket->id + 1 : 1;
            $ticketNo = 'TKT-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

            $ticket = Ticket::create([
                'ticket_no' => $ticketNo,
                'customer_id' => $validated['customer_id'] ?? null,
                'complain_type_id' => $validated['complain_type_id'] ?? null,
                'pop_id' => $validated['pop_id'] ?? null,
                'area_id' => $validated['area_id'] ?? null,
                'assigned_to' => $validated['assigned_to'] ?? null,
                'priority' => $validated['priority'],
                'status' => $validated['status'],
                'issues' => $validated['issues'],
                'note' => $validated['note'] ?? null,
                'ticket_for' => $validated['ticket_for'] ?? null,
                'percentage' => 0,
            ]);

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('ticket-attachments/' . $ticket->id, 'public');
                    $ticket->attachments()->create([
                        'name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'file_type' => $file->getClientMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                }
            }

            DB::commit();

            session()->flash('success', "Ticket {$ticketNo} created successfully.");
            return redirect()->route('tickets.show', $ticket->id);
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Failed to create ticket: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function show(Ticket $ticket)
    {
        $ticket->load([
            'customer', 'complainType', 'pop', 'area', 'assignedTo', 'attachments',
        ]);

        $statuses = TicketStatus::cases();
        $priorities = TicketPriority::cases();
        $users = User::all();

        return view('tickets.show', compact('ticket', 'statuses', 'priorities', 'users'));
    }

    public function edit(Ticket $ticket)
    {
        $customers = Customer::whereIn('status', ['active', 'inactive'])
            ->select('id', 'username', 'fullname', 'phone')
            ->get();
        $complainTypes = TicketComplainType::where('status', 'active')->get();
        $pops = PopBranch::where('status', 'active')->get();
        $areas = PopArea::where('status', 'active')->get();
        $priorities = TicketPriority::cases();
        $users = User::all();
        $statuses = TicketStatus::cases();

        return view('tickets.edit', compact(
            'ticket', 'customers', 'complainTypes', 'pops', 'areas',
            'priorities', 'users', 'statuses'
        ));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'complain_type_id' => 'nullable|exists:ticket_complain_types,id',
            'pop_id' => 'nullable|exists:pop_branches,id',
            'area_id' => 'nullable|exists:pop_areas,id',
            'assigned_to' => 'nullable|exists:users,id',
            'priority' => 'required|string',
            'status' => 'required|string',
            'issues' => 'required|string|max:5000',
            'actual_work' => 'nullable|string|max:3000',
            'percentage' => 'nullable|integer|min:0|max:100',
            'note' => 'nullable|string|max:2000',
            'ticket_for' => 'nullable|string|max:255',
            'started_at' => 'nullable|date',
            'completed_at' => 'nullable|date',
            'attachments' => 'nullable|array',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:10240',
        ]);

        try {
            DB::beginTransaction();

            if ($validated['status'] === TicketStatus::Completed->value && !$ticket->completed_at) {
                $validated['completed_at'] = now();
            }

            $ticket->update($validated);

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('ticket-attachments/' . $ticket->id, 'public');
                    $ticket->attachments()->create([
                        'name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'file_type' => $file->getClientMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                }
            }

            DB::commit();

            session()->flash('success', 'Ticket updated successfully.');
            return redirect()->route('tickets.show', $ticket->id);
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Failed to update ticket: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy(Ticket $ticket)
    {
        try {
            foreach ($ticket->attachments as $attachment) {
                if ($attachment->file_path && Storage::disk('public')->exists($attachment->file_path)) {
                    Storage::disk('public')->delete($attachment->file_path);
                }
            }
            $ticket->delete();
            session()->flash('success', 'Ticket deleted successfully.');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to delete ticket: ' . $e->getMessage());
        }
        return redirect()->route('tickets.index');
    }

    public function assign(Request $request, Ticket $ticket)
    {
        $request->validate([
            'assigned_to' => 'required|exists:users,id',
            'note' => 'nullable|string|max:1000',
        ]);

        try {
            $ticket->update([
                'assigned_to' => $request->assigned_to,
                'status' => $ticket->status === TicketStatus::Pending->value
                    ? TicketStatus::InProgress->value
                    : $ticket->status,
            ]);

            session()->flash('success', 'Ticket assigned successfully.');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to assign ticket: ' . $e->getMessage());
        }

        return redirect()->back();
    }

    public function removeAttachment($ticketId, $attachmentId)
    {
        $attachment = TicketAttachment::where('ticket_id', $ticketId)->findOrFail($attachmentId);

        try {
            if ($attachment->file_path && Storage::disk('public')->exists($attachment->file_path)) {
                Storage::disk('public')->delete($attachment->file_path);
            }
            $attachment->delete();
            session()->flash('success', 'Attachment removed successfully.');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to remove attachment: ' . $e->getMessage());
        }

        return redirect()->back();
    }
}
