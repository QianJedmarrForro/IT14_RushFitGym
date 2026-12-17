<article class="card info-card">
    <h2>Coach schedule</h2>
    <p>Weekly availability in Manila time</p>
    <dl>
        @foreach (['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'] as $day)
            @if (isset($schedule[$day]['from'], $schedule[$day]['until']))
                <dt><strong>{{ ucfirst($day) }}</strong></dt>
                <dd>{{ \Illuminate\Support\Carbon::parse($schedule[$day]['from'], 'Asia/Manila')->format('g:i A') }}–{{ \Illuminate\Support\Carbon::parse($schedule[$day]['until'], 'Asia/Manila')->format('g:i A') }}</dd>
            @endif
        @endforeach
    </dl>
</article>
