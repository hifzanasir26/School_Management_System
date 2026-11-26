@extends('admin.layout')

@section('content')
<div class="container mt-4">
  <h3>Add Student Payment / Fee</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if(session('summary'))
    @php $s = session('summary'); @endphp
    <div class="alert alert-info">
      <b>Summary:</b> Total: Rs. {{ $s['total'] }}, Discount: Rs. {{ $s['discount'] }}, Payable: Rs. {{ $s['discounted'] }}, Paid: Rs. {{ $s['paid'] }}, Pending: Rs. {{ $s['pending'] }}
    </div>
  @endif

  <form action="{{ route('payments.store') }}" method="POST" id="paymentForm">
    @csrf

    <div class="mb-3">
      <label>Student</label>
      <select name="student_id" class="form-select" required>
        <option value="">-- Select Student --</option>
        @foreach(\App\Models\User::where('role','student')->get() as $stu)
          <option value="{{ $stu->id }}">{{ $stu->name }} ({{ $stu->id }})</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label>Fee Structure (optional)</label>
      <select name="fee_structure_id" id="fee_structure_id" class="form-select">
        <option value="">-- None (enter course manually) --</option>
        @foreach($feeStructures as $fs)
          <option value="{{ $fs->id }}" data-total="{{ $fs->getTotalAmountAttribute() ?? 0 }}">
            {{ $fs->feeHead->name ?? 'No Head' }} - {{ $fs->class->name ?? '' }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label>Course Name</label>
      <input name="course_name" id="course_name" class="form-control" placeholder="e.g. Web Development">
    </div>

    <div class="row g-2">
      <div class="col-md-4">
        <label>Total Fee (Rs.)</label>
        <input type="number" step="0.01" name="total_fee" id="total_fee" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label>Discount (Rs.)</label>
        <input type="number" step="0.01" name="discount" id="discount" class="form-control" value="0">
      </div>
      <div class="col-md-4">
        <label>Payable (Total - Discount)</label>
        <input type="number" step="0.01" name="discounted_fee" id="discounted_fee" class="form-control" readonly>
      </div>
    </div>

    <div class="row g-2 mt-2">
      <div class="col-md-4">
        <label>Paid Now (Rs.)</label>
        <input type="number" step="0.01" name="paid_fee" id="paid_fee" class="form-control" value="0">
      </div>
      <div class="col-md-4">
        <label>Pending Fee</label>
        <input type="number" step="0.01" name="pending_fee" id="pending_fee" class="form-control" readonly>
      </div>
      <div class="col-md-4">
        <label>Due Date (if pending)</label>
        <input type="date" name="due_date" class="form-control">
      </div>
    </div>

    <div class="row g-2 mt-2">
      <div class="col-md-6">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control">
      </div>
      <div class="col-md-6">
        <label>Father Name</label>
        <input type="text" name="father_name" class="form-control">
      </div>
    </div>

    <div class="mb-3 mt-2">
      <label>Note</label>
      <textarea name="note" class="form-control"></textarea>
    </div>

    <div class="d-grid">
      <button class="btn btn-success">Save Payment</button>
    </div>
  </form>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
  const fsSelect = document.getElementById('fee_structure_id');
  const totalFee = document.getElementById('total_fee');
  const discount = document.getElementById('discount');
  const discounted = document.getElementById('discounted_fee');
  const paid = document.getElementById('paid_fee');
  const pending = document.getElementById('pending_fee');
  const courseInput = document.getElementById('course_name');

  function recompute(){
    const t = parseFloat(totalFee.value || 0);
    const d = parseFloat(discount.value || 0);
    const disc = Math.max(0, t - d);
    discounted.value = disc.toFixed(2);
    const p = parseFloat(paid.value || 0);
    const pend = Math.max(0, disc - p);
    pending.value = pend.toFixed(2);
  }

  fsSelect?.addEventListener('change', function(e){
    const opt = fsSelect.selectedOptions[0];
    if(opt && opt.dataset.total) {
      totalFee.value = opt.dataset.total;
      // optionally set course name from feeHead+class
      // courseInput.value = opt.text;
    }
    recompute();
  });

  totalFee.addEventListener('input', recompute);
  discount.addEventListener('input', recompute);
  paid.addEventListener('input', recompute);
});
</script>
@endsection

@endsection
