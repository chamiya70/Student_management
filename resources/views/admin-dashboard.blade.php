@include('component.head')
@include('component.navbar')
.<div class="container">
    <div class="row">
        <h2>CodeXpress</h2>
    </div>

    <div class="row">
        <li class="">
            <a href="{{ route('student.form') }}">Student Registration</a>
        </li>
    </div>
</div>
@include('component.script')
