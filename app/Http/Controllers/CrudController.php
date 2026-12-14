<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

abstract class CrudController extends Controller
{
    protected string $model;
    protected string $title = 'Records';
    protected string $route = 'patients';
    protected string $view = 'modules.index';
    /** columns: attribute => label */
    protected array $columns = [];
    protected array $searchFields = ['name'];
    protected array $rules = [];
    /** form fields: [name,label,type,options?] type=text|number|date|time|select|textarea|email|tel */
    protected array $fields = [];
    protected array $with = [];

    protected function query(Request $request)
    {
        $q = $this->model::query()->with($this->with);
        if ($request->filled('q')) {
            $term = $request->q;
            $q->where(function ($qq) use ($term) {
                foreach ($this->searchFields as $i => $f) {
                    $i === 0 ? $qq->where($f, 'like', "%{$term}%") : $qq->orWhere($f, 'like', "%{$term}%");
                }
            });
        }
        return $q->latest('id');
    }

    public function index(Request $request)
    {
        $records = $this->query($request)->paginate(15)->withQueryString();
        return view('modules.index', ['title'=>$this->title,'route'=>$this->route,'columns'=>$this->columns,'records'=>$records,'createRoute'=>$this->route.'.create']);
    }

    public function create()
    {
        return view('modules.create', ['title'=>'New '.$this->title,'route'=>$this->route,'fields'=>$this->fields,'record'=>null,'options'=>$this->formOptions()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules);
        $record = $this->beforeStore($data, $request);
        return redirect()->route($this->route.'.index')->with('success', $this->title.' created successfully.');
    }

    protected function beforeStore(array $data, Request $request)
    {
        return $this->model::create($data);
    }

    public function show($id)
    {
        $record = $this->model::with($this->with)->findOrFail($id);
        return view('modules.show', ['title'=>$this->title.' Details','route'=>$this->route,'columns'=>$this->columns,'record'=>$record]);
    }

    public function edit($id)
    {
        $record = $this->model::findOrFail($id);
        return view('modules.create', ['title'=>'Edit '.$this->title,'route'=>$this->route,'fields'=>$this->fields,'record'=>$record,'options'=>$this->formOptions()]);
    }

    public function update(Request $request, $id)
    {
        $record = $this->model::findOrFail($id);
        $data = $request->validate($this->rules);
        $record->update($data);
        return redirect()->route($this->route.'.index')->with('success', $this->title.' updated successfully.');
    }

    public function destroy($id)
    {
        $record = $this->model::findOrFail($id);
        $record->delete();
        return redirect()->route($this->route.'.index')->with('success', $this->title.' deleted.');
    }

    protected function formOptions(): array { return []; }
}
