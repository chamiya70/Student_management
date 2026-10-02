<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Student</title>

    <link rel="stylesheet"
          href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
</head>

<body>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header">
            <h3 class="mb-0">Student Registration Form</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('students.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label for="reg-no" class="form-label">
                        Registration Number
                    </label>

                    <input type="text"
                           class="form-control"
                           id="reg-no"
                           name="reg-no"
                           placeholder="Enter registration number"
                           required>
                </div>


                <div class="mb-3">
                    <label for="name" class="form-label">
                        Student Name
                    </label>

                    <input type="text"
                           class="form-control"
                           id="name"
                           name="name"
                           placeholder="Enter student name"
                           required>
                </div>


                <div class="mb-3">
                    <label for="address" class="form-label">
                        Address
                    </label>

                    <textarea class="form-control"
                              id="address"
                              name="address"
                              rows="3"
                              placeholder="Enter address"
                              required></textarea>
                </div>


                <div class="mb-3">
                    <label for="dob" class="form-label">
                        Date of Birth
                    </label>

                    <input type="date"
                           class="form-control"
                           id="dob"
                           name="dob"
                           required>
                </div>


                <div class="mb-3">
                    <label for="age" class="form-label">
                        Age
                    </label>

                    <input type="number"
                           class="form-control"
                           id="age"
                           name="age"
                           placeholder="Enter age"
                           min="1"
                           required>
                </div>


                <div class="mb-3">
                    <label for="weight" class="form-label">
                        Weight
                    </label>

                    <input type="number"
                           class="form-control"
                           id="weight"
                           name="weight"
                           placeholder="Enter weight in kg"
                           step="0.01"
                           min="0"
                           required>
                </div>


                <button type="submit" class="btn btn-primary">
                    Save Student
                </button>

                <button type="reset" class="btn btn-secondary">
                    Clear
                </button>

            </form>

        </div>
    </div>

</div>

<script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
