<?php

namespace Modules\Cargo\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Cargo\Http\DataTables\PackagesDataTable;
use Modules\Cargo\Http\Requests\PackageRequest;
use Modules\Cargo\Entities\Package;
use Modules\Acl\Repositories\AclRepository;
use Modules\Cargo\Entities\Branch;
use Modules\Cargo\Entities\Staff;
use Modules\Cargo\Entities\ClientPackage;
use Modules\Cargo\Entities\Client;
use Modules\Cargo\Entities\Country;

class PackageController extends Controller
{
    private $aclRepo;

    public function __construct(AclRepository $aclRepository)
    {
        $this->aclRepo = $aclRepository;
        // check on permissions
        // $this->middleware('can:manage-packages');
        // $this->middleware('can:view-packages')->only('index');
        // $this->middleware('can:view-packages')->only('show');
        // $this->middleware('can:create-packages')->only('create', 'store');
        // $this->middleware('can:edit-packages')->only('edit', 'update');
        // $this->middleware('can:delete-packages')->only('delete', 'multiDestroy');
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(PackagesDataTable $dataTable)
    {
        breadcrumb([
            [
                'name' => __('cargo::view.packages'),
            ],
        ]);
        $data_with = [];
        $share_data = array_merge(get_class_vars(PackagesDataTable::class), $data_with);
        $adminTheme = env('ADMIN_THEME', 'adminLte');
        return $dataTable->render('cargo::' . $adminTheme . '.pages.packages.index', $share_data);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        breadcrumb([
            [
                'name' => __('cargo::view.dashboard'),
                'path' => fr_route('admin.dashboard')
            ],
            [
                'name' => __('cargo::view.packages'),
                'path' => fr_route('packages.index')
            ],
            [
                'name' => __('cargo::view.packages'),
            ]
        ]);
        $adminTheme = env('ADMIN_THEME', 'adminLte');
        $countries = Country::where('covered', 1)->get();

        return view('cargo::' . $adminTheme . '.pages.packages.create', compact('countries'));

    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(PackageRequest $request)
    {

        $data = $request->only(['name', 'cost', 'min_pound', 'guide_cut', 'iva_por', 'seguro_por', 'cargo_domicilio_fijo', 'impuestos_fijos', 'otros_cargos', 'descuento_por', 'country_id']);
        $data['name'] = json_encode($request->name);

        //crear json para guardar los precios por agencia
        $branches=Branch::where('is_archived',0)->get();

        //recorrer los branches y guardar el precio en el json
        $dataBranch=[];
        foreach ($branches as $branch) {

            $new_branch  = array('branch_id' => $branch->id, 'price' => $request->cost);
            array_push($dataBranch, $new_branch);
        }

        $data['price_agencia']=json_encode($dataBranch);

        $package = Package::create($data);

        $clients = Client::all();
        $client_packages = array();
        foreach ($clients as $client) {

            $new_client_package  = array('client_id' => $client->id, 'package_id' => $package->id, 'name' => $data['name']);
            array_push($client_packages, $new_client_package);
        }
        ClientPackage::insert($client_packages);
        return redirect()->route('packages.index')->with(['message_alert' => __('cargo::messages.created')]);
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        $adminTheme = env('ADMIN_THEME', 'adminLte');
        return view('cargo::' . $adminTheme . '.show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        breadcrumb([
            [
                'name' => __('cargo::view.packages'),
                'path' => fr_route('packages.index')
            ],
            [
                'name' => __('cargo::view.edit_package')
            ],
        ]);
        $package = Package::findOrFail($id);
        $adminTheme = env('ADMIN_THEME', 'adminLte');

        //sacar el precio de la agencia
        $userBranch = Branch::where('user_id',auth()->user()->id)->first();
        $branch_id= null;
        if($userBranch){
            $branch_id= $userBranch->id;
        }else{
        $userStaff  = Staff::where('user_id',auth()->user()->id)->first();
        if($userStaff){
            $branch_id= $userStaff->branch_id;
        }

        }

        if($branch_id){
            if($package->price_agencia && $package->price_agencia != ''){
                $dataBranch=json_decode($package->price_agencia,true);
                foreach ($dataBranch as $branchPrice) {
                    if($branchPrice['branch_id']==$branch_id){
                        $package->price_agencia=$branchPrice['price'];
                    }
                }
            }
        }else{
            $package->price_agencia=$package->cost;
        }

        $countries = Country::where('covered', 1)->get();

        return view('cargo::' . $adminTheme . '.pages.packages.edit', compact('package', 'countries'))->with(['model' => $package]);

        //return view('cargo::' . $adminTheme . '.pages.packages.edit')->with(['model' => $package]);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(PackageRequest $request, $id)
    {
        if (env('DEMO_MODE') == 'On') {
            return redirect()->back()->with(['error_message_alert' => __('view.demo_mode')]);
        }

        $userBranch = Branch::where('user_id',auth()->user()->id)->first();
        $branch_id= null;
        if($userBranch){
            $branch_id= $userBranch->id;
        }else{
        $userStaff  = Staff::where('user_id',auth()->user()->id)->first();
        if($userStaff){
            $branch_id= $userStaff->branch_id;
        }

        }

        $package = Package::findOrFail($id);

        if($branch_id){
            if($package->price_agencia && $package->price_agencia != ''){
                //editar el precio y  verificar q esten todas las agencias
                $branches=Branch::where('is_archived',0)->get();
                $dataBranch=json_decode($package->price_agencia,true);
                $dataBranchNew=[];
                $counter=0;
                foreach ($branches as $branch) {
                    $found=false;
                    foreach ($dataBranch as $branchPrice) {
                        if($branchPrice['branch_id']==$branch->id){

                            if($branch_id==$branch->id){
                                $dataBranchNew[$counter]=array('branch_id' => $branch->id, 'price' => $request->price_agencia);
                            }else{
                                $dataBranchNew[$counter]=array('branch_id' => $branch->id, 'price' => $branchPrice['price']);
                            }
                            $found=true;
                            $counter++;
                        }
                    }
                    if(!$found){
                        if($branch_id==$branch->id){
                            $new_branch  = array('branch_id' => $branch->id, 'price' => $request->price_agencia);
                        }else{
                            $new_branch  = array('branch_id' => $branch->id, 'price' => $package->cost);
                        }
                        array_push($dataBranchNew, $new_branch);
                        $counter++;
                    }
                }

                $package->price_agencia=json_encode($dataBranchNew);
                $package->save();
                return redirect()->route('packages.index')->with(['message_alert' => __('cargo::messages.saved')]);
            }
        }



        $data = $request->only(['name', 'cost', 'min_pound', 'guide_cut', 'iva_por', 'seguro_por', 'cargo_domicilio_fijo', 'impuestos_fijos', 'otros_cargos', 'descuento_por', 'country_id']);
        $data['name'] = json_encode($request->name);
        $package->update($data);
        return redirect()->route('packages.index')->with(['message_alert' => __('cargo::messages.saved')]);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        if (env('DEMO_MODE') == 'On') {
            return redirect()->back()->with(['error_message_alert' => __('view.demo_mode')]);
        }

        Package::destroy($id);
        ClientPackage::where('package_id', $id)->delete();
        return response()->json(['message' => __('cargo::messages.deleted')]);
    }


    /**
     * Remove multi user from database.
     * @param Request $request
     * @return Renderable
     */
    public function multiDestroy(Request $request)
    {
        if (env('DEMO_MODE') == 'On') {
            return redirect()->back()->with(['error_message_alert' => __('view.demo_mode')]);
        }

        $ids = $request->ids;
        Package::destroy($ids);
        ClientPackage::whereIn('package_id', $ids)->delete();
        return response()->json(['message' => __('cargo::messages.multi_deleted')]);
    }

    public function post_config_package_costs(Request $request)
    {
        $counter = 0;
        foreach ($request->package_id as $package) {
            $pack = Package::find($request->package_id[$counter]);
            $pack->cost = $request->package_extra[$counter];
            $pack->save();
            $counter++;
        }
        return redirect()->back()->with(['message_alert' => __('cargo::messages.saved')]);
    }


    function getId()
    {

         //sacar el precio de la agencia
         $userBranch = Branch::where('user_id',auth()->user()->id)->first();
         $branch_id= null;
         if($userBranch){
             $branch_id= $userBranch->id;
         }else{
         $userStaff  = Staff::where('user_id',auth()->user()->id)->first();
         if($userStaff){
             $branch_id= $userStaff->branch_id;
         }

         }

        $id = $_GET['id'];

        //get user

        $user=Auth::user();
        $package = Package::findOrFail($id);
        $package->user=$user;

        if($branch_id){
            if($package->price_agencia && $package->price_agencia != ''){
                $dataBranch=json_decode($package->price_agencia,true);
                foreach ($dataBranch as $branchPrice) {
                    if($branchPrice['branch_id']==$branch_id){
                        $package->price_agencia=$branchPrice['price'];
                        $package->cost=$branchPrice['price'];
                    }
                }
            }
        }


        return response()->json($package);
    }
}
