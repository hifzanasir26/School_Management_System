@extends('admin.layout')

@section('content')
    <div class="container mt-4">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i> Add Student Fee</h4>
            </div>
            
            <div class="card-body p-4">

                {{-- Success Message --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Payment Summary --}}
                @if (session('summary'))
                    @php $s = session('summary'); @endphp
                    <div class="alert alert-info shadow-sm">
                        <h6 class="mb-2"><i class="fas fa-receipt me-2"></i> Payment Summary</h6>
                        <ul class="list-unstyled mb-0">
                            <li><strong>Total Fee:</strong> Rs. {{ $s['total_fee'] }}</li>
                            <li><strong>Discount:</strong> Rs. {{ $s['discount'] ?? 0 }}</li>
                            <li><strong>After Discount:</strong> Rs. {{ $s['discounted_total'] }}</li>
                            <li><strong>Paid:</strong> Rs. {{ $s['paid'] }}</li>
                            <li><strong>Remaining:</strong> Rs. {{ $s['remaining'] }}</li>
                        </ul>
                    </div>
                @endif

                <form action="{{ route('student-fees.store') }}" method="POST">
                    @csrf

                    {{-- Student --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="fas fa-user-graduate me-1"></i> Select Student</label>
                        <select name="student_id" class="form-select shadow-sm" required>
                            <option value="">-- Select Student --</option>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}">
                                    {{ $student->name }}
                                    @if (!empty($student->mobno))
                                        ({{ $student->mobno }})
                                    @endif
                                </option>
                            @endforeach
                        </select>

                    </div>

                    {{-- Fee Structure --}}
                    {{-- Class Selection --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="fas fa-school me-1"></i> Select Class</label>
                        <select name="class_id" id="classSelect" class="form-select shadow-sm" required>
                            <option value="">-- Select Class --</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>


                    {{-- Fee Info --}}
                    <div id="fee-info" class="alert alert-secondary shadow-sm d-none"></div>

                    {{-- Discount --}}
                    <div class="mb-3" id="discount-box">
                        <label class="form-label fw-bold"><i class="fas fa-percent me-1"></i> Discount (Rs.)</label>
                        <input type="number" name="discount" id="discount" class="form-control shadow-sm" step="0.01"
                            value="0">
                    </div>

                    {{-- Installment Number --}}
                    {{-- <div class="mb-3">
    <label class="form-label fw-bold">
        <i class="fas fa-list-ol me-1"></i> Select Installment Number
    </label>
    <select name="installment_no" class="form-select shadow-sm" required>
        <option value="">-- Select Installment --</option>
        <option value="1">1st Installment</option>
        <option value="2">2nd Installment</option>
        <option value="3">3rd Installment</option>
        <option value="4">4th Installment</option>
        <option value="5">5th Installment</option>
        <option value="6">6th Installment</option>
        <option value="7">7th Installment</option>
        <option value="8">8th Installment</option>
        <option value="9">9th Installment</option>
        <option value="10">10th Installment</option>
    </select>
</div> --}}  
                    {{-- Registration Fee --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-receipt me-1"></i> Registration Fee (Rs.)
                        </label>
                        <input type="number" name="registration_fee" class="form-control shadow-sm" step="0.01"
                            placeholder="Enter registration fee (optional)">
                    </div>


                    {{-- Amount --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="fas fa-coins me-1"></i> Amount Paid</label>
                        <input type="number" name="amount" class="form-control shadow-sm" step="0.01" 
                            placeholder="Enter amount (Rs.)">
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg shadow">
                            <i class="fas fa-save me-2"></i> Save Fee
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- AJAX --}}
   <script>
document.addEventListener('DOMContentLoaded', function() {
    const studentSelect = document.querySelector('[name="student_id"]');
    const classSelect = document.querySelector('[name="class_id"]');
    const infoBox = document.getElementById('fee-info');
    const discountInput = document.getElementById('discount');

    function fetchRemaining() {
        let studentId = studentSelect.value;
        let classId = classSelect.value;

        if (studentId && classId) {
            fetch("{{ route('student-fees.remaining') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    student_id: studentId,
                    class_id: classId
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.error) {
                    infoBox.classList.remove('alert-info');
                    infoBox.classList.add('alert-danger');
                    infoBox.innerHTML = `<strong>${data.error}</strong>`;
                    infoBox.classList.remove('d-none');
                    return;
                }

                let discountedTotal = data.student_decided_fee - data.discount;
                let remaining = data.remaining;

                infoBox.classList.remove('d-none');
                infoBox.classList.remove('alert-danger');
                infoBox.classList.add('alert-info');
                infoBox.innerHTML = `
                    <h6 class="mb-2"><i class="fas fa-info-circle me-1"></i> Fee Details</h6>
                    <ul class="list-unstyled mb-0">
                       
                        <li><strong>Course Full Fee:</strong> Rs. ${data.course_full_fee}</li>
                        <li><strong>Student Decided Fee:</strong> Rs. ${data.student_decided_fee}</li>
                        <li><strong>Discount:</strong> Rs. ${data.discount}</li>
                        <li><strong>Already Paid:</strong> Rs. ${data.already_paid}</li>
                        <li><strong>Remaining:</strong> Rs. ${remaining}</li>
                    </ul>
                `;

                // 🔒 Make discount readonly if already applied
                if (data.discount > 0) {
                    discountInput.value = data.discount;
                    discountInput.setAttribute('readonly', true);
                } else {
                    discountInput.removeAttribute('readonly');
                    discountInput.value = 0;
                }
            })
            .catch(err => {
                console.error(err);
            });
        }
    }

    // ✅ Correct event listeners
    studentSelect.addEventListener('change', fetchRemaining);
    classSelect.addEventListener('change', fetchRemaining);
});
</script>

@endsection

{{-- <li><strong>Student Name:</strong> ${data.student_name}</li>
        <li><strong>Phone:</strong> ${data.phone}</li>
        <li><strong>Course:</strong> ${data.class_name}</li> --}}
 