<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Http\Resources\CompanyResource;
use App\Http\Resources\ProductResource;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class CompanyController extends Controller
{
    public function index()
    {
        return response()->json(CompanyResource::collection(Company::all()), 200);
    }

    public function store(StoreCompanyRequest $request)
    {
        $company = Company::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'address' => $request->address,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return response()->json([
            'message' => 'Company created successfully',
            'company' => CompanyResource::make($company)
        ], 201);

    }

    public function show(String $id)
    {
        $company = Company::findOrFail($id);
        return response()->json(
            [
            "company" => CompanyResource::make($company),
            "products" => ProductResource::collection($company->products)
            ], 200);
    }

    public function update(UpdateCompanyRequest $request, string $id)
{
    $company = Company::findOrFail($id);

    $data = $request->validated();

    if (isset($data['name'])) {
        $data['slug'] = $this->makeUniqueSlug($data['name'], $company->id);
    }

    $company->update($data);

    return response()->json([
        'message' => 'Company updated successfully',
        'company' => CompanyResource::make($company)
    ], 200);
}

    
    public function destroy(Company $company)
    {
        //
    }

    private function makeUniqueSlug(string $name, int $companyId): string
{
    $slug = Str::slug($name);
    $originalSlug = $slug;
    $count = 1;

    while (
        Company::where('slug', $slug)
            ->where('id', '!=', $companyId)
            ->exists()
    ) {
        $slug = $originalSlug . '-' . $count;
        $count++;
    }

    return $slug;
}

}
