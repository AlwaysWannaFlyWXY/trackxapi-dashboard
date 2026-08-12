<?php

namespace App\Http\Controllers;

use App\Services\TrackxApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function index(string $resource, TrackxApi $api): View
    {
        $definition = $this->definition($resource);
        return view('resources.index', compact('resource', 'definition') + ['items' => $api->collection($definition['endpoint'])]);
    }

    public function create(string $resource): View
    {
        return view('resources.form', ['resource' => $resource, 'definition' => $this->definition($resource), 'item' => [], 'editing' => false]);
    }

    public function store(Request $request, string $resource, TrackxApi $api): RedirectResponse
    {
        $definition = $this->definition($resource);
        $result = $api->create($definition['endpoint'], $this->payload($request, $definition));
        return $this->redirect($resource, $result, 'created');
    }

    public function edit(string $resource, string $id, TrackxApi $api): View|RedirectResponse
    {
        $definition = $this->definition($resource);
        $item = $api->find($definition['endpoint'], $id);
        return $item ? view('resources.form', compact('resource', 'definition', 'item') + ['editing' => true]) : redirect()->route('resources.index', $resource)->with('error', 'Record not found.');
    }

    public function update(Request $request, string $resource, string $id, TrackxApi $api): RedirectResponse
    {
        $definition = $this->definition($resource);
        $result = $api->update($definition['endpoint'], $id, $this->payload($request, $definition, true));
        return $this->redirect($resource, $result, 'updated');
    }

    public function destroy(string $resource, string $id, TrackxApi $api): RedirectResponse
    {
        $definition = $this->definition($resource);
        return $this->redirect($resource, $api->delete($definition['endpoint'], $id), 'deleted');
    }

    private function definition(string $resource): array
    {
        abort_unless($definition = config("trackx.resources.{$resource}"), 404);
        return $definition;
    }

    private function payload(Request $request, array $definition, bool $isUpdate = false): array
    {
        $payload = [];
        foreach ($definition['fields'] as $field => $type) {
            $value = $request->input($field);
            if ($type === 'boolean') { $payload[$field] = $request->boolean($field); continue; }
            if ($isUpdate && in_array($field, $definition['secret'] ?? [], true) && blank($value)) { continue; }
            if ($type === 'json') { $payload[$field] = json_decode($value ?: '[]', true); continue; }
            if (! blank($value)) { $payload[$field] = $value; }
        }
        return $payload;
    }

    private function redirect(string $resource, array $result, string $action): RedirectResponse
    {
        return redirect()->route('resources.index', $resource)->with($result['ok'] ? 'success' : 'error', $result['ok'] ? "Record {$action}." : $result['message']);
    }
}
