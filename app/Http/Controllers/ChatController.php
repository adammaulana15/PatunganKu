<?php

namespace App\Http\Controllers;

use App\Models\DuesBill;
use App\Models\OrganizationSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('chat.index', [
            'layout' => 'layouts.app',
            'config' => [
                'url' => route('chat.messages'), 'send' => route('chat.send'), 'base' => url('chat/messages'),
                'admin' => $user->isAdmin(), 'developer' => false, 'me' => $user->id,
            ],
        ]);
    }

    public function messages(Request $request)
    {
        $user = $request->user();
        $thread = $this->thread($request, $user);
        $messages = $this->history($user->organization_id, $thread, $user);

        if ($last = $messages->last()) {
            DB::table('chat_reads')->updateOrInsert(['user_id' => $user->id, 'thread' => $thread], ['last_id' => $last['id']]);
        }

        // Tagihan yang dapat dilampirkan pada chat pribadi.
        $bills = $thread ? DuesBill::whereHas('member', fn ($q) => $q->where('user_id', $thread))
            ->whereIn('status', $user->isAdmin() ? ['unpaid', 'pending'] : ['pending'])
            ->latest('due_date')->limit(30)->get()
            ->map(fn (DuesBill $b) => ['id' => $b->id, 'status' => $b->status,
                'label' => ($b->type?->name).' '.$b->periodLabel().' - Rp '.number_format($b->amount, 0, ',', '.')])
            : [];

        return response()->json(['messages' => $messages, 'bills' => $bills, 'threads' => $this->threads($user)]);
    }

    public function send(Request $request)
    {
        $user = $request->user();
        $thread = $this->thread($request, $user);
        $data = $request->validate([
            'body' => 'required_without:bill_id|nullable|string|max:1000',
            'bill_id' => 'nullable|integer',
        ]);
        $type = 'text';
        $body = trim((string) ($data['body'] ?? ''));
        $billId = null;

        if ($data['bill_id'] ?? null) {
            abort_unless($thread, 422);
            $bill = DuesBill::whereHas('member', fn ($q) => $q->where('user_id', $thread))->findOrFail($data['bill_id']);
            abort_unless(in_array($bill->status, $user->isAdmin() ? ['unpaid', 'pending'] : ['pending']), 422);
            $type = $user->isAdmin() && $bill->status === 'unpaid' ? 'reminder' : 'confirm';
            $billId = $bill->id;
            $body = $body ?: ($type === 'reminder'
                ? 'Mohon segera menyelesaikan pembayaran berikut.'
                : ($user->isAdmin() ? 'Pembayaran berikut sedang diperiksa.' : 'Saya sudah membayar, mohon dikonfirmasi.'));
        }

        $this->store($user->organization_id, $thread, $body, $user->id, false, $type, $billId);

        return response()->json(['ok' => true]);
    }

    public function destroy(Request $request, int $id)
    {
        $user = $request->user();
        $query = DB::table('chat_messages')->where('id', $id)->where('organization_id', $user->organization_id);
        // Pengelola boleh merapikan chat grup; selain itu hanya pesan sendiri.
        $query->where(fn ($q) => $q->where('user_id', $user->id)->when($user->isAdmin(), fn ($w) => $w->orWhere('thread', 0)));
        abort_unless($query->delete(), 403);

        return response()->json(['ok' => true]);
    }

    public function pin(Request $request, int $id)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $group = DB::table('chat_messages')->where('organization_id', $request->user()->organization_id)->where('thread', 0);
        $message = (clone $group)->where('id', $id)->first();
        abort_unless($message, 404);
        (clone $group)->update(['pinned' => false]);
        (clone $group)->where('id', $id)->update(['pinned' => ! $message->pinned]);

        return response()->json(['ok' => true]);
    }

    public function developer(int $group)
    {
        OrganizationSetting::findOrFail($group);

        return view('chat.index', [
            'layout' => 'super.layout',
            'config' => [
                'url' => route('super.chat.messages', $group), 'send' => route('super.chat.send', $group), 'base' => '',
                'admin' => false, 'developer' => true, 'me' => 0,
            ],
        ]);
    }

    public function developerMessages(int $group)
    {
        return response()->json(['messages' => $this->history($group, 0, null), 'bills' => [], 'threads' => []]);
    }

    public function developerSend(Request $request, int $group)
    {
        OrganizationSetting::findOrFail($group);
        $data = $request->validate(['body' => 'required|string|max:1000']);
        $this->store($group, 0, $data['body'], null, true);

        return response()->json(['ok' => true]);
    }

    public static function unreadTotal(User $user): int
    {
        return DB::table('chat_messages as m')
            ->leftJoin('chat_reads as r', fn ($j) => $j->on('r.thread', '=', 'm.thread')->where('r.user_id', $user->id))
            ->where('m.organization_id', $user->organization_id)
            ->when(! $user->isAdmin(), fn ($q) => $q->whereIn('m.thread', [0, $user->id]))
            ->where(fn ($q) => $q->whereNull('m.user_id')->orWhere('m.user_id', '!=', $user->id))
            ->whereRaw('m.id > coalesce(r.last_id, 0)')->count();
    }

    private function thread(Request $request, User $user): int
    {
        $thread = (int) $request->input('thread', 0);
        if ($thread === 0) {
            return 0;
        }
        $allowed = $user->isAdmin()
            ? User::where('id', $thread)->where('organization_id', $user->organization_id)->where('role', 'member')->exists()
            : $thread === $user->id;
        abort_unless($allowed, 403);

        return $thread;
    }

    private function store(int $organization, int $thread, string $body, ?int $userId, bool $developer, string $type = 'text', ?int $billId = null): void
    {
        DB::table('chat_messages')->insert([
            'organization_id' => $organization, 'thread' => $thread, 'user_id' => $userId,
            'is_developer' => $developer, 'type' => $type, 'body' => $body, 'dues_bill_id' => $billId, 'created_at' => now(),
        ]);
    }

    private function history(int $organization, int $thread, ?User $viewer)
    {
        $rows = DB::table('chat_messages as m')->leftJoin('users as u', 'u.id', '=', 'm.user_id')
            ->where('m.organization_id', $organization)->where('m.thread', $thread)
            ->where(fn ($q) => $q->where('m.pinned', true)->orWhereIn('m.id', DB::table('chat_messages')
                ->where('organization_id', $organization)->where('thread', $thread)->orderByDesc('id')->limit(80)->pluck('id')))
            ->orderBy('m.id')->get(['m.*', 'u.name', 'u.role']);
        $bills = $viewer ? DuesBill::whereKey($rows->pluck('dues_bill_id')->filter())->get()->keyBy('id') : collect();

        return $rows->map(function ($m) use ($viewer, $bills) {
            $bill = $bills->get($m->dues_bill_id);
            $link = match (true) {
                $bill && $viewer->isAdmin() && $bill->status === 'pending' => [route('admin.payments.show', $bill->id), 'Periksa bukti'],
                $bill && ! $viewer->isAdmin() && $bill->status === 'unpaid' => [route('member.pay.form', $bill->id), 'Bayar sekarang'],
                default => null,
            };

            return [
                'id' => (int) $m->id, 'user' => (int) $m->user_id, 'body' => $m->body, 'type' => $m->type,
                'name' => $m->is_developer ? 'Developer' : $m->name,
                'role' => $m->is_developer ? 'developer' : $m->role,
                'pinned' => (bool) $m->pinned,
                'time' => \Illuminate\Support\Carbon::parse($m->created_at)->format('d/m H:i'),
                'bill' => $bill ? ['title' => $bill->type?->name.' '.$bill->periodLabel(),
                    'amount' => 'Rp '.number_format($bill->amount, 0, ',', '.'), 'status' => $bill->statusLabel(), 'link' => $link] : null,
            ];
        });
    }

    private function threads(User $user): array
    {
        $members = $user->isAdmin()
            ? User::where('organization_id', $user->organization_id)->where('role', 'member')->orderBy('name')->get(['id', 'name'])
            : collect([(object) ['id' => $user->id, 'name' => 'Bendahara']]);
        $latest = DB::table('chat_messages')->where('organization_id', $user->organization_id)
            ->where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', '!=', $user->id))
            ->selectRaw('thread, max(id) as last_id')->groupBy('thread')->pluck('last_id', 'thread');
        $read = DB::table('chat_reads')->where('user_id', $user->id)->pluck('last_id', 'thread');
        $new = fn (int $t) => ($latest[$t] ?? 0) > ($read[$t] ?? 0);

        return collect([['id' => 0, 'name' => 'Grup', 'new' => $new(0), 'last' => PHP_INT_MAX]])
            ->concat($members->map(fn ($m) => ['id' => $m->id, 'name' => $m->name, 'new' => $new($m->id), 'last' => (int) ($latest[$m->id] ?? 0)]))
            ->sortByDesc('last')->values()->all();
    }
}
