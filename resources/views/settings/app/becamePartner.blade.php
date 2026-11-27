@extends('layouts.app')
@section('content')
<div class="page-wrapper">
  <div class="row page-titles">
    <div class="col-md-5 align-self-center">
      <h3 class="text-themecolor">{{ trans('lang.become_partner')}}</h3>
    </div>
    <div class="col-md-7 align-self-center">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">{{trans('lang.dashboard')}}</a></li>
        <li class="breadcrumb-item active">{{ trans('lang.become_partner')}}</li>
      </ol>
    </div>
  </div>
  <div class="card-body">
    <div class="error_top"></div>
    <div class="row restaurant_payout_create">
      <div class="restaurant_payout_create-inner">
        <fieldset>
          <legend>{{trans('lang.become_partner')}}</legend>
          
          <div class="form-group row width-100">
            <label class="col-4 control-label">{{ trans('lang.driver_play_store_link')}} <span
                class="global_distance_type"></span></label>
            <div class="col-7">
              <input type="text" class="form-control" id="driver_play_store">
            </div>
          </div>
          <div class="form-group row width-100">
            <label class="col-4 control-label">{{ trans('lang.driver_ios_store_link')}} </label>
            <div class="col-7">
              <input type="text" class="form-control" id="driver_ios_store">
            </div>
          </div>
          <div class="form-group row width-100">
            <label class="col-4 control-label">{{ trans('lang.store_play_store_link')}} <span
                class="global_distance_type"></span></label>
            <div class="col-7">
              <input type="text" class="form-control" id="store_play_store">
            </div>
          </div>
         <div class="form-group row width-100">
            <label class="col-4 control-label">{{ trans('lang.store_ios_store_link')}} <span
                class="global_distance_type"></span></label>
            <div class="col-7">
              <input type="text" class="form-control" id="store_ios_store">
            </div>
          </div>
        </fieldset>
      </div>
    </div>
    <div class="form-group col-12 text-center">
      <button type="button" class="btn btn-primary edit-setting-btn"><i class="fa fa-save"></i>
        {{trans('lang.save')}}</button>
      <a href="{{url('/dashboard')}}" class="btn btn-default"><i class="fa fa-undo"></i>{{trans('lang.cancel')}}</a>
    </div>
  </div>
  @endsection
  @section('scripts')
  <script>
    var database=firebase.firestore();
    var ref_deliverycharge=database.collection('settings').doc("BecomePartner");
    $(document).ready(function() {
      jQuery("#data-table_processing").show();
      ref_deliverycharge.get().then(async function(snapshots_charge) {
        var deliveryChargeSettings=snapshots_charge.data();
        if(deliveryChargeSettings==undefined) {
          database.collection('settings').doc('BecomePartner').set({'driver_play_store': '','driver_ios_store': '','store_play_store': '','store_ios_store': ''});
        }
        jQuery("#data-table_processing").hide();
        try {
         
          $("#driver_play_store").val(deliveryChargeSettings.driver_play_store);
          $("#driver_ios_store").val(deliveryChargeSettings.driver_ios_store);
          $("#store_play_store").val(deliveryChargeSettings.store_play_store);
           $("#store_ios_store").val(deliveryChargeSettings.store_ios_store);
        } catch(error) {
        }
      });
      $(".edit-setting-btn").click(function() {
        var driver_play_store=$('#driver_play_store').val();
        var driver_ios_store=$("#driver_ios_store").val();
        var store_play_store=$("#store_play_store").val();
        var store_ios_store=$("#store_ios_store").val();
          database.collection('settings').doc("BecomePartner").update({'driver_play_store': driver_play_store,'driver_ios_store': driver_ios_store,'store_play_store': store_play_store,'store_ios_store':store_ios_store}).then(function(result) {
            window.location.href='{{ url("settings/app/becomePartner")}}';
          });
        
      })
    })
  </script>
  @endsection