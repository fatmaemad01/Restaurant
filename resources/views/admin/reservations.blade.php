@php
  $pagetitle = 'Reservations';
  $icon = 'fas fa-calendar-check';
  $currentPage = 'reservations';
  $searchPlaceholder = 'Search by customer name, email or phone';
@endphp

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => 'Reservations']
    ]" />

@endsection

@extends('admin.adminhome')

@section('content')

<div class="col-lg-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <p class="text-muted mb-2">Manage all incoming reservations | <small class="text-muted fw-bold">{{ $reservations->count() }}
          reservation found</small></p>
      @if(isset($search))
      <p>Results for: <strong>{{ $search }}</strong></p>
    @endif
      <div class="table-responsive">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th> # </th>
              <th> Name </th>
              <th> Email </th>
              <th> Time </th>
              <th> Date </th>
              <th> Message </th>
            </tr>
          </thead>
          <tbody>
            @foreach($reservations as $reservation)
        <tr>
          <td> {{$reservation->id}} </td>
          <td> {{$reservation->name}} </td>
          <td>{{$reservation->email}}</td>
          <td>{{$reservation->time}}</td>
          <td>{{$reservation->date}}</td>
          <td>{{$reservation->message}}</td>

        </tr>
      @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

@endSection