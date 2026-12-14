@extends('layouts.app')
@section('content')
@include('workspaces.v1.Projects.v1.partials.form', [
    'project' => $project,
    'formAction' => route('projects.update', $project->id),
    'submitLabel' => 'Save changes',
    'pageTitle' => 'Edit project',
    'pageSubtitle' => 'Update the project details, icon, and labels.',
    'breadcrumb' => 'Edit',
    'cancelUrl' => route('projects.show', $project->id),
    'requireIcon' => false,
])
@endsection
