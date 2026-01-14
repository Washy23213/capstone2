@extends('layouts.auth')



@section('title', 'Alumni Registration')

@section('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/registration.css') }}">
@endsection

@section('content')
<form action="{{ route('register.submit') }}" method="POST" id="multiStepForm" class="registration-form">
    @csrf

    {{-- ================= PERSONAL INFO ================= --}}
    <fieldset class="form-step active">
        <legend>Personal Information</legend>

        <label for="firstname">First Name:</label>
        <input type="text" id="firstname" name="firstname" required>

        <label for="middlename">Middle Name:</label>
        <input type="text" id="middlename" name="middlename" required>

        <label for="lastname">Last Name:</label>
        <input type="text" id="lastname" name="lastname" required>

        <label for="suffix">Suffix:</label>
        <input type="text" id="suffix" name="suffix">

        <label for="birthdate">Date of Birth:</label>
        <input type="date" id="birthdate" name="birthdate" required>

        <label for="gender">Gender:</label>
        <select id="gender" name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>

        <label for="civilstatus">Civil Status:</label>
        <select id="civilstatus" name="civilstatus" required>
            <option value="">Select Status</option>
            <option value="Single">Single</option>
            <option value="Married">Married</option>
            <option value="Divorced">Divorced</option>
            <option value="Widowed">Widowed</option>
            <option value="Separated">Separated</option>
        </select>

        <button type="button" class="next-btn">Next</button>
    </fieldset>

    {{-- ================= ADDRESS ================= --}}
    <fieldset class="form-step">
        <legend>Address</legend>

        <label for="country">Country:</label>
        <select id="country" name="country" required>
            <option value="">Select Country</option>
            {{-- Populate from DB --}}
        </select>

        <label for="regionOfOrigin">Region of Origin:</label>
        <select id="regionOfOrigin" name="regionOfOrigin" required>
            <option value="">Select Region</option>
        </select>

        <label for="municipalityCity">Municipality/City:</label>
        <input type="text" id="municipalityCity" name="municipalityCity" required>

        <button type="button" class="previous-btn">Previous</button>
        <button type="button" class="next-btn">Next</button>
    </fieldset>

    {{-- ================= HIGH SCHOOL ================= --}}
    <fieldset class="form-step">
        <legend>High School Program</legend>
        <p>For CMU alumnus/alumna in High School only. Select "N/A" if not applicable.</p>

        <label for="highschool">High School Program Graduated:</label>
        <select id="highschool" name="highschool" required>
            <option value="">Select Program</option>
            <option value="N/A">N/A</option>
        </select>

        <label for="yearGraduatedHS">Year Graduated:</label>
        <select type="number" id="yearGraduatedHS" name="yearGraduatedHS" min="1900" max="2100" required>
            <option value="">Select Year</option>
        </select>

        <button type="button" class="previous-btn">Previous</button>
        <button type="button" class="next-btn">Next</button>
    </fieldset>

    {{-- ================= UNDERGRADUATE ================= --}}
    <fieldset class="form-step">
        <legend>Undergraduate Degree Data</legend>

        <label for="department">College:</label>
        <select id="department" name="department" required>
            <option value="">Select College</option>
            {{-- Populate from DB --}}
        </select>

        <label for="degree">Bachelor’s Degree Graduated:</label>
        <select id="degree" name="degree" required>
            <option value="">Select Degree</option>
        </select>

        <label for="major">Degree Major:</label>
        <select id="major" name="major" required>
            <option value="">Select Major</option>
            <option value="Other">Other</option>
        </select>

        <label for="otherMajor">If Other, Please Specify:</label>
        <input type="text" id="otherMajor" name="otherMajor" placeholder="Specify Major">

        <label for="yearGraduated">Year Graduated:</label>
        <select id="yearGraduated" name="yearGraduated" required>
            <option value="">Select Year</option>
            {{-- Populate dynamically --}}
        </select>

        <button type="button" class="previous-btn">Previous</button>
        <button type="button" class="next-btn">Next</button>
    </fieldset>

    {{-- ================= MASTER'S ================= --}}
    <fieldset class="form-step">
        <legend>Master’s Degree Data</legend>

        <label for="master">Master of:</label>
        <select id="master" name="master">
            <option value="">Select Master's Program</option>
        </select>

        <label for="mastmajor">Major in:</label>
        <select id="mastmajor" name="mastmajor">
            <option value="">Select Major</option>
        </select>

        <label for="othermastMajor">Others (specify):</label>
        <input type="text" id="othermastMajor" name="othermastMajor" placeholder="Enter other major">

        <label for="mastyearGraduated">Year Graduated:</label>
        <select id="mastyearGraduated" name="mastyearGraduated">
            <option value="">Select Year</option>
        </select>

        <button type="button" class="previous-btn">Previous</button>
        <button type="button" class="next-btn">Next</button>
    </fieldset>

    {{-- ================= DOCTORATE ================= --}}
    <fieldset class="form-step">
        <legend>Doctorate Degree Data</legend>

        <label for="doctorate">Doctor of:</label>
        <select id="doctorate" name="doctorate">
            <option value="">Select Doctorate Program</option>
        </select>

        <label for="doctmajor">Major in:</label>
        <select id="doctmajor" name="doctmajor">
            <option value="">Select Major</option>
        </select>

        <label for="otherdoctMajor">Others (specify):</label>
        <input type="text" id="otherdoctMajor" name="otherdoctMajor" placeholder="Enter other major">

        <label for="doctyearGraduated">Year Graduated:</label>
        <select id="doctyearGraduated" name="doctyearGraduated">
            <option value="">Select Year</option>
        </select>

        <button type="button" class="previous-btn">Previous</button>
        <button type="button" class="next-btn">Next</button>
    </fieldset>

    {{-- ================= NON-DEGREE ================= --}}
    <fieldset class="form-step">
        <legend>Non-Degree Data</legend>

        <label for="nondegree">Non-Degree Program Graduated:</label>
        <select id="nondegree" name="nondegree">
            <option value="">Select Program</option>
        </select>

        <label for="nondegreeyearGraduated">Year Graduated:</label>
        <select id="nondegreeyearGraduated" name="nondegreeyearGraduated">
            <option value="">Select Year</option>
        </select>

        <button type="button" class="previous-btn">Previous</button>
        <button type="button" class="next-btn">Next</button>
    </fieldset>

    {{-- ================= EDUCATIONAL BACKGROUND ================= --}}
    <fieldset class="form-step">
        <legend>Educational Background (Upon Graduation)</legend>

        <label for="honorORaward">Honor or Award Received as a Student:</label>
        <select id="honorORaward" name="honorORaward">
            <option value="">Select Honor or Award</option>
        </select>

        <label for="proExam">Professional Examination Passed:</label>
        <select id="proExam" name="proExam" required>
            <option value="">Select Examination</option>
        </select>

        <label for="proExamyear">Year Taken:</label>
        <select type="number" id="proExamyear" name="proExamyear" min="1900" max="2100" required>
             <option value="">Select Year</option>
        </select>

        <label for="proExamreason">Reason for Taking the Course:</label>
        <select id="proExamreason" name="proExamreason" required>
            <option value="">Select Reason</option>
        </select>

        <label for="trainingcount">Number of Trainings Attended After Graduation:</label>
        <select id="trainingcount" name="trainingcount" required>
            <option value="">Select Number</option>
        </select>

        <button type="button" class="previous-btn">Previous</button>
        <button type="button" class="next-btn">Next</button>
    </fieldset>

    {{-- ================= FINAL STEP / SUBMIT ================= --}}
    <fieldset class="form-step">
        <legend>Comments & Suggestions</legend>

        <label for="curriculum">Comments on Course Curriculum:</label>
        <textarea id="curriculum" name="curriculum" rows="3" required></textarea>

        <label for="employability">Comments on Employability:</label>
        <textarea id="employability" name="employability" rows="3" required></textarea>

        <label for="facilities_experience">Experience with Facilities:</label>
        <select id="facilities_experience" name="facilities_experience" required>
            <option value="">Select Option</option>
            <option value="Very Satisfied">Very Satisfied</option>
            <option value="Satisfied">Satisfied</option>
            <option value="Not Satisfied">Not Satisfied</option>
        </select>

        <label for="facilities_comments">Suggestions to Improve Facilities:</label>
        <textarea id="facilities_comments" name="facilities_comments" rows="3" required></textarea>

        <button type="button" class="previous-btn">Previous</button>
        <button type="submit" class="submit-btn">Submit</button>

    </fieldset>
</form>
@endsection

@section('scripts')
<script src="{{ asset('frontend/js/registration.js') }}"></script>
@endsection
