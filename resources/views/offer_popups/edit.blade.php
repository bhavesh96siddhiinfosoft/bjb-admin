@extends('layouts.app')
@section('content')
<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Offer Popup</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{url('/dashboard')}}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('offer-popups') }}">Offer Popups</a>
                </li>
                <li class="breadcrumb-item active">Edit Offer</li>
            </ol>
        </div>
    </div>

    <div class="card-body">
        <div class="error_top" style="display:none"></div>

        <div class="row restaurant_payout_create">
            <div class="restaurant_payout_create-inner">
                <fieldset>
                    <legend>Edit Offer Popup</legend>

                    <!-- TITLE -->
                    <div class="form-group row width-50">
                        <label class="col-3 control-label">Title</label>
                        <div class="col-7">
                            <input type="text" class="form-control title">
                        </div>
                    </div>

                    <!-- DESCRIPTION -->
                    <div class="form-group row width-100">
                        <label class="col-3 control-label">Description</label>
                        <div class="col-7">
                            <textarea class="form-control description"></textarea>
                        </div>
                    </div>

                    <!-- RESTAURANT -->
                    <div class="form-group row width-50">
                        <label class="col-3 control-label">Restaurant</label>
                        <div class="col-7">
                            <select id="vendor_select" class="form-control">
                                <option value="">Select Restaurant</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row width-50">
                        <label class="col-3 control-label">Showing Time After App Open</label>
                        <div class="col-7">
                            <div class="control-inner d-flex align-items-center">
                                <input type="number" class="form-control delay_seconds" required min="1">
                                <span class="ml-2">seconds</span>
                            </div>
                        </div>
                    </div>
                   

                    <!-- IMAGE -->
                    <div class="form-group row width-100">
                        <label class="col-3 control-label">Image</label>
                        <div class="col-7">
                            <input type="file" onChange="handleFileSelect(event)">
                            <div class="offer_image mt-2"></div>
                        </div>
                    </div>

                   
                    </div>

                </fieldset>
            </div>
        </div>

        <div class="form-group col-12 text-center btm-btn">
            <button type="button" class="btn btn-primary save-btn">
                <i class="fa fa-save"></i> Save
            </button>

            <a href="{{ route('offer-popups') }}" class="btn btn-default">
                <i class="fa fa-undo"></i> Cancel
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
var database = firebase.firestore();
var storageRef = firebase.storage().ref('images');

var photo = "";
var zoneId = "";
var fileName = "";

$(document).ready(function () {

    let id = "{{ request()->route('id') }}";

    // ✅ Load restaurants
    database.collection('vendors').get().then(snapshot => {
        snapshot.docs.forEach(doc => {
            let d = doc.data();
            $('#vendor_select').append(`<option value="${d.id}">${d.title}</option>`);
        });
    });

    // ✅ Vendor change → zoneId set
    $("#vendor_select").on("change", async function(){

        let vendorId = $(this).val();

        if(!vendorId){
            zoneId = "";
            return;
        }

        let snap = await database.collection('vendors')
            .where('id','==',vendorId)
            .get();

        if(!snap.empty){
            zoneId = snap.docs[0].data().zoneId ?? "";
        }
    });

    // ✅ Load existing offer data
    database.collection('offer_popups').doc(id).get().then(doc => {

        if(doc.exists){
            let d = doc.data();

            $(".title").val(d.title);
            $(".description").val(d.description);

            setTimeout(() => {
                $("#vendor_select").val(d.restaurantId).trigger("change");
            }, 300);

            zoneId = d.zoneId ?? "";

            // ✅ IMPORTANT (delaySeconds load)
            $(".delay_seconds").val(d.delaySeconds ?? '');

            if(d.image){
                $(".offer_image").html(`<img src="${d.image}" width="80">`);
            }
        }

    });

    // ✅ SAVE UPDATE
    $(".save-btn").click(async function(){

        let title = $(".title").val();
        let description = $(".description").val();
        let restaurantId = $("#vendor_select").val();
        let delaySeconds = $(".delay_seconds").val();

        // ✅ validation
        if(title == '' || description == '' || !restaurantId || !delaySeconds){
            alert("Please fill all required fields");
            return;
        }

        if(delaySeconds <= 0){
            alert("Enter valid delay time");
            return;
        }

        // ✅ get zoneId again (safe)
        if(restaurantId){
            let snap = await database.collection('vendors')
                .where('id','==', restaurantId)
                .get();

            if(!snap.empty){
                zoneId = snap.docs[0].data().zoneId ?? "";
            }
        }

        let imageUrl = await storeImage();

        // ✅ FINAL UPDATE DATA
        let updateData = {
            title: title,
            description: description,
            restaurantId: restaurantId,
            zoneId: zoneId,
            delaySeconds: parseInt(delaySeconds),
            id: id
        };

        // only update image if changed
        if(imageUrl){
            updateData.image = imageUrl;
        }

        database.collection('offer_popups').doc(id).update(updateData)
        .then(()=>{
            window.location.href = "{{ route('offer-popups') }}";
        });

    });

});

// ✅ Image upload
async function storeImage(){
    if(photo == "") return "";

    photo = photo.replace(/^data:image\/[a-z]+;base64,/, "");
    let upload = await storageRef.child(fileName)
        .putString(photo,'base64',{contentType:'image/jpg'});

    return await upload.ref.getDownloadURL();
}

// ✅ Image preview
function handleFileSelect(evt) {
    var f = evt.target.files[0];
    var reader = new FileReader();

    reader.onload = function(e) {
        photo = e.target.result;
        fileName = Date.now() + "_" + f.name;

        $(".offer_image").html(`<img src="${photo}" width="80">`);
    };

    reader.readAsDataURL(f);
}
</script>
@endsection