@extends('admin.layouts.admin')

@section('content')
<div class="card bg-dark border-secondary">
    <div class="card-header border-secondary d-flex justify-content-between align-items-center">
        <h4 class="card-title text-white mb-0">
            Events on {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
        </h4>
        <a href="{{ route('admin.calendar.index') }}" class="btn btn-outline-light btn-sm">Back to Calendar</a>
    </div>
    <div class="card-body">
        @if($items->isEmpty())
            <p class="text-muted mb-0">No events found for this date.</p>
        @else
            <div class="list-group">
                @foreach($items as $event)
                    <div class="list-group-item bg-dark text-white border-secondary d-flex justify-content-between align-items-start">
                        <button type="button"
                                class="btn btn-link p-0 text-left text-white js-day-event"
                                data-index="{{ $loop->index }}">
                            <span class="mr-3 mt-1"
                                  style="width:10px;height:10px;border-radius:50%;display:inline-block;background:{{ $event['color'] }};"></span>
                            <span>
                                <strong>{{ $event['time'] }}</strong> - {{ $event['title'] }}
                                @if(!empty($event['notes']))
                                    <br><small class="text-muted">{{ $event['notes'] }}</small>
                                @endif
                            </span>
                        </button>

                        @if(($event['type'] ?? null) === 'reminder' && !empty($event['reminder_id']))
                            <form method="POST"
                                  action="{{ route('admin.calendar.reminders.destroy', $event['reminder_id']) }}"
                                  onsubmit="return confirm('Delete this reminder?');"
                                  class="ml-3">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<div class="modal fade" id="dayEventDetailsModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content bg-dark border-secondary text-white">
      <div class="modal-header border-secondary">
        <h5 class="modal-title">Event Details</h5>
        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body" id="dayEventDetailsBody"></div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dayItems = @json($items->values());

    document.querySelectorAll('.js-day-event').forEach(function (el) {
        el.addEventListener('click', function () {
            const idx = Number(this.dataset.index);
            const p = dayItems[idx] || {};

            let rows = [
                ['Title', p.title],
                ['Type', p.type],
                ['Date', @json(\Carbon\Carbon::parse($date)->format('d M Y'))],
                ['Time', p.time]
            ];

            if (p.type === 'order_created' || p.type === 'order_status') {
                rows = rows.concat([
                    ['Order No', p.order_no],
                    ['User Name', p.user_name],
                    ['Status', p.status],
                    ['Amount', p.amount],
                    ['Payment Method', p.payment_method]
                ]);
            } else if (p.type === 'user') {
                rows = rows.concat([
                    ['User Name', p.name],
                    ['Email', p.email]
                ]);
            } else if (p.type === 'product' || p.type === 'category') {
                rows = rows.concat([
                    ['Name', p.name]
                ]);
            } else if (p.type === 'reminder') {
                rows = rows.concat([
                    ['Priority', p.priority],
                    ['Notes', p.notes]
                ]);
            }

            rows = rows.filter(function (row) {
                return row[1] !== undefined && row[1] !== null && row[1] !== '';
            });

            const html = rows.map(function (row) {
                return `<p><strong>${row[0]}:</strong> ${row[1]}</p>`;
            }).join('');

            document.getElementById('dayEventDetailsBody').innerHTML = html;
            $('#dayEventDetailsModal').modal('show');
        });
    });
});
</script>
@endpush
