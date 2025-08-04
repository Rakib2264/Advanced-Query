@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Custom Pagination</h2>



    <table class="table table-bordered">

        <thead class="table-dark">

            <tr>

                <th>ID</th>

                <th>Name</th>

                <th>Email</th>

            </tr>

        </thead>

        <tbody>

            @foreach ($users as $user)

                <tr>

                    <td>{{ $user->id }}</td>

                    <td>{{ $user->name }}</td>

                    <td>{{ $user->email }}</td>

                </tr>

            @endforeach

        </tbody>

    </table>



    @php

        $totalPages = ceil($total / $perPage);

        $pages = range(1, $totalPages); 

    @endphp



    <nav>

        <ul class="pagination">

            {{-- Previous --}}

            <li class="page-item {{ $currentPage == 1 ? 'disabled' : '' }}">

                <a class="page-link" href="{{ url('/?page=' . ($currentPage - 1)) }}">Previous</a>

            </li>



            @foreach ($pages as $i)

                <li class="page-item {{ $currentPage == $i ? 'active' : '' }}">

                    <a class="page-link" href="{{ url('/?page=' . $i) }}">{{ $i }}</a>

                </li>

            @endforeach



            {{-- Next --}}

            <li class="page-item {{ $currentPage == $totalPages ? 'disabled' : '' }}">

                <a class="page-link" href="{{ url('/?page=' . ($currentPage + 1)) }}">Next</a>

            </li>

        </ul>

    </nav>

</div>

@endsection    