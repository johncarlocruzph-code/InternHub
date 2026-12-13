<x-app-layout>
    <x-slot name="header">
        <h2>Security log</h2>
        <p>The most recent security events from the application log, newest first.</p>
    </x-slot>

    <div class="card card-pad">
        <dl class="stat-row">
            @foreach ($counts as $name => $count)
                <div>
                    <dt>{{ ucfirst($name) }}</dt>
                    <dd>{{ $count }}</dd>
                </div>
            @endforeach
        </dl>
    </div>

    <div class="card" style="margin-top: 1rem;">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Event</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td class="num">{{ $event['time'] }}</td>
                            <td>{{ $event['event'] }}</td>
                            <td class="cell-wrap">{{ $event['details'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-row">No security events recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
