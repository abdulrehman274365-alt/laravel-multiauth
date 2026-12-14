@extends('layouts.app')
@section('content')
@include('workspaces.v1.Projects.v1.partials.form', [
    'project' => null,
    'formAction' => route('projects.store'),
    'submitLabel' => 'Save project',
    'pageTitle' => 'Add project',
    'pageSubtitle' => 'Add the project name, icon, and labels.',
    'breadcrumb' => 'Add',
    'cancelUrl' => route('projects.index'),
    'requireIcon' => true,
])
@endsection
