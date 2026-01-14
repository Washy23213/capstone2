@extends('layouts.app')

@section('title', 'Surveys')

@section('content')
<h1 class="page-title">Survey List</h1>

<div class="survey-card">
    <div class="overflow-x-auto">
        <table class="survey-table">
            <thead>
                <tr>
                    <th>Survey ID</th>
                    <th>Title</th>
                    <th>Available Until</th>
                    <th>Action</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>001</td>
                    <td>Alumni Tracer Study 2025</td>
                    <td>July 15, 2025</td>
                    <td><button class="answer-btn">Answer Survey</button></td>
                    <td><span class="status not-answered">Not Answered</span></td>
                </tr>

                <tr>
                    <td>002</td>
                    <td>CMU Graduate Satisfaction Survey</td>
                    <td>August 30, 2025</td>
                    <td><button class="answer-btn">Answer Survey</button></td>
                    <td><span class="status not-answered">Not Answered</span></td>
                </tr>

                <tr>
                    <td>003</td>
                    <td>Employment Status Data Form</td>
                    <td>December 31, 2025</td>
                    <td><button class="completed-btn" disabled>Completed</button></td>
                    <td><span class="status answered">Answered</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
