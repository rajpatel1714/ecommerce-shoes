@extends('admin.layouts.admin')

@section('content')

  <div class="card bg-dark border-secondary">
      <div class="card-header border-secondary d-flex justify-content-between align-items-center flex-wrap">
          <h4 class="card-title text-white mb-0">Business Calendar</h4>
          <div class="d-flex align-items-center flex-nowrap">
              <input type="date"
                     id="calendarDatePicker"
                     class="form-control form-control-sm mr-2 bg-dark text-white border-secondary"
                     style="width: 150px;"
                     title="Jump to month">
              <button class="btn btn-carolina btn-sm text-nowrap" data-toggle="modal" data-target="#addReminderModal">+ Add Reminder</button>
          </div>
      </div>
      <div class="card-body">
          <div id="admin-calendar"></div>
      </div>
  </div>

  <div class="modal fade" id="eventDetailsModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content bg-dark border-secondary text-white">
        <div class="modal-header border-secondary">
          <h5 class="modal-title">Event Details</h5>
          <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <div class="modal-body" id="eventDetailsBody"></div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="addReminderModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <form method="POST" action="{{ route('admin.calendar.reminders.store') }}" class="modal-content bg-dark border-secondary">
        @csrf
        <div class="modal-header border-secondary">
          <h5 class="modal-title text-white">Add Reminder</h5>
          <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label class="text-secondary">Title</label>
            <input type="text" name="title" class="form-control bg-dark text-white border-secondary" required>
          </div>
          <div class="form-group">
            <label class="text-secondary">Notes</label>
            <textarea name="notes" class="form-control bg-dark text-white border-secondary" rows="3"></textarea>
          </div>
          <div class="form-group">
            <label class="text-secondary">Reminder Date & Time</label>
            <input type="datetime-local" name="reminder_at" class="form-control bg-dark text-white border-secondary" required>
          </div>
          <div class="form-group mb-0">
            <label class="text-secondary">Priority</label>
            <select name="priority" class="form-control bg-dark text-white border-secondary" required>
              <option value="medium">Medium</option>
              <option value="high">High</option>
              <option value="low">Low</option>
            </select>
          </div>
        </div>
        <div class="modal-footer border-secondary">
          <button type="submit" class="btn btn-carolina">Save Reminder</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
      const el = document.getElementById('admin-calendar');
      const datePicker = document.getElementById('calendarDatePicker');
      if (!el) return;

      function toMonthValue(d) {
          return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`;
      }

      function toDateValue(d) {
          return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
      }

      function toWeekValue(d) {
          const x = new Date(Date.UTC(d.getFullYear(), d.getMonth(), d.getDate()));
          x.setUTCDate(x.getUTCDate() + 4 - (x.getUTCDay() || 7));
          const yearStart = new Date(Date.UTC(x.getUTCFullYear(), 0, 1));
          const weekNo = Math.ceil((((x - yearStart) / 86400000) + 1) / 7);
          return `${x.getUTCFullYear()}-W${String(weekNo).padStart(2, '0')}`;
      }

      function weekValueToDate(v) {
          const parts = (v || '').split('-W');
          if (parts.length !== 2) return null;
          const y = Number(parts[0]);
          const w = Number(parts[1]);
          if (!y || !w) return null;

          const simple = new Date(Date.UTC(y, 0, 1 + (w - 1) * 7));
          const dow = simple.getUTCDay();
          const isoStart = new Date(simple);
          if (dow <= 4) {
              isoStart.setUTCDate(simple.getUTCDate() - (dow || 7) + 1);
          } else {
              isoStart.setUTCDate(simple.getUTCDate() + 8 - dow);
          }
          return new Date(isoStart.getUTCFullYear(), isoStart.getUTCMonth(), isoStart.getUTCDate());
      }

      function syncPicker(viewType, d) {
          if (!datePicker || !d) return;

          if (viewType === 'dayGridMonth') {
              datePicker.type = 'month';
              datePicker.title = 'Jump to month';
              datePicker.style.width = '150px';
              datePicker.value = toMonthValue(d);
          } else if (viewType === 'timeGridWeek' || viewType === 'listWeek') {
              datePicker.type = 'week';
              datePicker.title = 'Jump to week';
              datePicker.style.width = '170px';
              datePicker.value = toWeekValue(d);
          } else {
              datePicker.type = 'date';
              datePicker.title = 'Jump to date';
              datePicker.style.width = '170px';
              datePicker.value = toDateValue(d);
          }
      }

      const calendar = new FullCalendar.Calendar(el, {
          initialView: 'dayGridMonth',
          height: 'auto',
          contentHeight: 700,
          dayMaxEventRows: 3,
          dayMaxEvents: 3,
          headerToolbar: {
              left: 'prev,next today',
              center: 'title',
              right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
          },
          datesSet: function(info) {
              if (!datePicker || !info.view || !info.view.currentStart) return;
              syncPicker(info.view.type, info.view.currentStart);
          },
          events: '{{ route('admin.calendar.events') }}',
          moreLinkClick: function(info) {
              const d = info.date;
              const day = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
              if (info.jsEvent) {
                  info.jsEvent.preventDefault();
                  info.jsEvent.stopPropagation();
              }
              window.location.assign(`{{ route('admin.calendar.day-events') }}?date=${day}`);
              return 'none';
          },
          dateClick: function(info) {
              window.location.href = `{{ route('admin.calendar.day-events') }}?date=${info.dateStr}`;
          },
          eventClick: function(info) {
              const p = info.event.extendedProps || {};
              const startAt = info.event.start ? info.event.start.toLocaleString() : '';
              let rows = [['Title', info.event.title], ['Date/Time', startAt]];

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
              } else if (p.type === 'reminder') {
                  rows = rows.concat([
                      ['Priority', p.priority],
                      ['Notes', p.notes]
                  ]);
              } else if (p.type === 'product' || p.type === 'category') {
                  rows = rows.concat([
                      ['Name', p.name]
                  ]);
              }

              rows = rows.filter(function(row) {
                  return row[1] !== undefined && row[1] !== null && row[1] !== '';
              });

              const html = rows.map(function(row) {
                  return `<p><strong>${row[0]}:</strong> ${row[1]}</p>`;
              }).join('');

              document.getElementById('eventDetailsBody').innerHTML = html;
              $('#eventDetailsModal').modal('show');
          }
      });

      calendar.render();

      if (datePicker) {
          const today = new Date();
          syncPicker(calendar.view.type, today);
          datePicker.addEventListener('change', function() {
              if (!this.value) return;
              if (this.type === 'month') {
                  calendar.gotoDate(`${this.value}-01`);
                  return;
              }
              if (this.type === 'week') {
                  const jump = weekValueToDate(this.value);
                  if (jump) {
                      calendar.gotoDate(jump);
                  }
                  return;
              }
              calendar.gotoDate(this.value);
          });
      }
  });
  </script>
@endpush
