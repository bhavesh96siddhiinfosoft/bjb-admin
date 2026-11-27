@extends('layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">{{ trans('lang.offer_popups') }}</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ url('/dashboard') }}">{{ trans('lang.dashboard') }}</a>
                </li>
                <li class="breadcrumb-item active">{{ trans('lang.offer_popups') }}</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">
        <div class="card border">
            <div class="card-header d-flex justify-content-between align-items-center border-0">
                <h3 class="mb-0">{{ trans('lang.offer_popups') }}</h3>

                <a class="btn btn-primary create-offer-btn" href="{{ route('offer-popups.create') }}">
                    <i class="mdi mdi-plus mr-2"></i> {{ trans('lang.create_offer') }}
                </a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="offerTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>{{ trans('lang.title') }}</th>
                                <th>{{ trans('lang.description') }}</th>
                                <th>{{ trans('lang.image') }}</th>
                                <th>{{ trans('lang.restaurant') }}</th>
                                <th>{{ trans('lang.created_at') }}</th>
                                <!-- <th>Status</th> -->
                                <th>{{ trans('lang.action') }}</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    var database = firebase.firestore();
    var ref = database.collection('offer_popups').where('status','==',true); // ✅ fetch all

    $(document).ready(function () {

        // ✅ Prevent multiple active offers
        $(document).on("click", ".create-offer-btn", async function(e){
            e.preventDefault();

            try{
                let snapshot = await database.collection('offer_popups')
                    .where('status','==',true)
                    .get();

                if(snapshot.size > 0){
                    alert("{{ trans('lang.offer_already_active') }}");
                    return;
                }

                window.location.href = "{{ route('offer-popups.create') }}";

            }catch(error){
                console.log(error);
                alert("{{ trans('lang.something_went_wrong') }}");
            }
        });

        const table = $('#offerTable').DataTable({
            pageLength: 10,
            processing: true,
            serverSide: false,

            ajax: async function (data, callback) {

                let records = [];
                const snapshot = await ref.get();

                if(snapshot.empty){
                    callback({ data: [] });
                    return;
                }

                await Promise.all(snapshot.docs.map(async (doc) => {

                    let d = doc.data();
                    d.id = doc.id;

                    let restaurantName = await getrestaurantName(d.restaurantId);

                    let createdAt = d.createdAt?.toDate 
                        ? new Date(d.createdAt.toDate()).toLocaleString() 
                        : '';

                    // let statusBadge = d.status 
                    //     ? `<span class="badge badge-success">{{ trans('lang.active') }}</span>`
                    //     : `<span class="badge badge-secondary">{{ trans('lang.inactive') }}</span>`;

                    records.push([
                        d.title ?? '',
                        d.description ?? '',
                        `<img src="${d.image ?? ''}" width="60" style="border-radius:6px;">`,
                        restaurantName ?? '',
                        createdAt,
                        // statusBadge,

                        `<span class="action-btn d-flex align-items-center gap-1">
                            <a href="{{ url('/offer-popups/edit') }}/${d.id}">
                                <i class="mdi mdi-lead-pencil text-primary"></i>
                            </a>

                            <a href="javascript:void(0)" onclick="deleteOffer('${d.id}')">
                                <i class="mdi mdi-delete text-danger"></i>
                            </a>
                        </span>`
                    ]);
                }));

                callback({ data: records });
            }
        });
    });


    // ✅ Restaurant name
    async function getrestaurantName(id){
        if(!id) return '';

        let snap = await database.collection('vendors')
            .where('id','==',id)
            .get();

        return !snap.empty ? snap.docs[0].data().title : '';
    }


    // ✅ Soft delete (status false)
    function deleteOffer(id){
        if(confirm("{{ trans('lang.confirm_delete') }}")){

            firebase.firestore().collection('offer_popups').doc(id).update({
                status: false
            }).then(()=>{
                location.reload();
            });
        }
    }
</script>
@endsection

