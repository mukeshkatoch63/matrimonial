<?php 
    $aadhar_img = $this->Crud_model->get_type_name_by_id('member', $this->session->userdata['member_id'], 'aadhar_image');
    
    $pan_img = $this->Crud_model->get_type_name_by_id('member', $this->session->userdata['member_id'], 'pan_image');
?>
<div class="feature feature--boxed-border feature--bg-1 pt-3 pb-0 pl-3 pr-3 mb-3 border_top2x">
    <div id="info_attach_document">
        <div class="card-inner-title-wrapper pt-0">
            <h3 class="card-inner-title pull-left">
                Attach Document
            </h3>
            <div class="pull-right">
                <button type="button" id="unhide_document_info" <?php if ($privacy_status_data[0]['document_info'] == 'yes') {?> ==style="display: none" <?php }?> class="btn btn-base-1 btn-sm btn-icon-only btn-shadow mb-1" onclick="unhide_section('document_info')">
                <i class="fa fa-unlock"></i> <?=translate('show')?>
                </button>
                <button type="button" id="hide_document_info" <?php if ($privacy_status_data[0]['document_info'] == 'no') {?> style="display: none" <?php }?> class="btn btn-dark btn-sm btn-icon-only btn-shadow mb-1" onclick="hide_section('document_info')">
                <i class="fa fa-lock"></i> <?=translate('hide')?>
                </button>
                <button type="button" class="btn btn-base-1 btn-sm btn-icon-only btn-shadow mb-1" onclick="edit_document_section('attach_document')">
                <i class="ion-edit"></i>
                </button>              
            </div>
        </div>
        <div class="table-full-width">
            <div class="table-full-width">
                <table class="table table-profile table-responsive table-striped table-bordered table-slick">
                    <tbody>
                        <tr>
                            <td class="td-label">
                                <span>Aadhar Card</span>
                            </td>
                            <td>
                                <?php if(!empty($aadhar_img)){?>
                                <img src="<?php echo base_url('uploads/document_image/'.$aadhar_img);?>" style="height:15%; width:15%;" >
                                <?php }?>
                            </td>
                            <td class="td-label">
                                <span>Pan Card</span>
                            </td>
                            <td>
                                <?php if(!empty($aadhar_img)){?>
                                <img src="<?php echo base_url('uploads/document_image/'.$pan_img);?>" style="height:15%; width:15%;" >
                                <?php }?>
                               
                            </td>
                        </tr>
                     
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="edit_attach_document" style="display: none">
        <div class="card-inner-title-wrapper pt-0">
            <h3 class="card-inner-title pull-left">
                <?php echo translate('present_address')?>
            </h3>
            <div class="pull-right">
                <button type="button" class="btn btn-success btn-sm btn-icon-only btn-shadow" onclick="save_section_attach()"><i class="ion-checkmark"></i></button>
                <button type="button" class="btn btn-danger btn-sm btn-icon-only btn-shadow" onclick="load_section_attact('attach_document')"><i class="ion-close"></i></button>
            </div>
        </div>
        
        <div class='clearfix'></div>
               
        <form action="<?=base_url()?>home/profile/update_attach_document" method="POST" enctype="multipart/form-data" id="form_attach_document" class="form-default" role="form">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group has-feedback">
                        <label for="first_name" class="text-uppercase c-gray-light">Aadhar Card</label>
                         <input type="file" name="document_image" id="document_image" onchange="readURL1(this);" required>
                        <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                        <div class="help-block with-errors" id="show_error" style="color:red;"></div>
                        <?php if(!empty($aadhar_img)){?>
                                <img src="<?php echo base_url('uploads/document_image/'.$aadhar_img);?>" style="height:15%; width:15%;" >
                                <?php }?>
                         <img src="" id="aadhar_img" style="height:5%; width:5%; display:none;">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group has-feedback">
                        <label for="state" class="text-uppercase c-gray-light">Pan Card</label>
                      <input type="file" name="document_image1" id="document_image1" onchange="readURL2(this);">
                        <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                        <div class="help-block with-errors" id="show_error1"></div>
                         <?php if(!empty($aadhar_img)){?>
                                <img src="<?php echo base_url('uploads/document_image/'.$pan_img);?>" style="height:15%; width:15%;" >
                                <?php }?>
                        <img src="" id="pan_img" style="height:5%; width:5%; display:none;">
                    </div>
                </div>
            </div>
           
        </form>
    </div>
</div>
<script>
    
</script>