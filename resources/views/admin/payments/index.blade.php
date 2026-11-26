@extends('admin.layout')

@section('content')
<div class="container mt-4">
  <h3>Payments</h3>

  <form id="batchForm" method="POST" action="{{ route('voucher.batch') }}">
    @csrf
    <input type="hidden" name="type" id="batchType" value="submitted">
    <div class="mb-2">
      <button type="button" class="btn btn-primary" onclick="setBatchType('submitted')">Print Submitted Vouchers</button>
      <button type="button" class="btn btn-warning" onclick="setBatchType('pending')">Print Pending Vouchers</button>
    </div>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th><input type="checkbox" id="selectAll"></th>
          <th>Student</th>
          <th>Course</th>
          <th>Total</th>
          <th>Discount</th>
          <th>Payable</th>
          <th>Paid</th>
          <th>Pending</th>
          <th>Due Date</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($payments as $p)
          <tr>
            <td><input type="checkbox" name="ids[]" class="selectItem" value="{{ $p->id }}"></td>
            <td>{{ $p->student->name }}<br><small>{{ $p->phone }}</small></td>
            <td>{{ $p->course_name ?? $p->feeStructure->feeHead->name ?? '-' }}</td>
            <td>Rs. {{ number_format($p->total_fee,2) }}</td>
            <td>Rs. {{ number_format($p->discount,2) }}</td>
            <td>Rs. {{ number_format($p->discounted_fee,2) }}</td>
            <td>Rs. {{ number_format($p->paid_fee,2) }}</td>
            <td>Rs. {{ number_format($p->pending_fee,2) }}</td>
            <td>{{ $p->due_date?->format('d M Y') }}</td>
            <td>{{ ucfirst($p->status) }}</td>
            <td>
              <a href="{{ route('voucher.submitted', $p->id) }}" class="btn btn-sm btn-secondary" target="_blank">Submitted</a>
              <a href="{{ route('voucher.pending', $p->id) }}" class="btn btn-sm btn-warning" target="_blank">Pending</a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </form>
</div>

@section('scripts')
<script>
document.getElementById('selectAll').addEventListener('change', function(e){
  document.querySelectorAll('.selectItem').forEach(cb=> cb.checked = e.target.checked);
});

function setBatchType(type){
  document.getElementById('batchType').value = type;
  // check something selected
  const any = Array.from(document.querySelectorAll('.selectItem')).some(i=>i.checked);
  if(!any){ alert('Select at least one record'); return; }
  document.getElementById('batchForm').submit();
}
</script>
@endsection

@endsection
