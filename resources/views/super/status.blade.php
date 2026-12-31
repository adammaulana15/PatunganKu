@if ($u->last_seen_at && \Illuminate\Support\Carbon::parse($u->last_seen_at)->gte(now()->subMinutes(5)))
<span class="badge bg-success">Online</span>
@elseif ($u->last_seen_at)
<span class="badge bg-secondary">Offline</span> <small>{{ \Illuminate\Support\Carbon::parse($u->last_seen_at)->locale('id')->diffForHumans() }}</small>
@else
<small class="text-secondary">Belum tercatat</small>
@endif
