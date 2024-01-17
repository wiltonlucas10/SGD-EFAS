
<div class="modal" id="modal-msg">
 <div class="modal-dialog">
   <div class="modal-content">
     <div class="modal-header bg-warning" style="text-align:center" >
       <i class="text-black fas fa-exclamation-triangle fa-3x" id="modal-icon"></i> &nbsp;&nbsp;&nbsp; <h4 class="modal-title">{{ $notification->title }}</h4>
       <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
         <span aria-hidden="true">&times;</span>
       </button>
     </div>
     <div class="modal-body">
       <div id="modal-text">
         {!! $notification->text !!}
       </div>
     </div>
     <div class="modal-footer justify-content-between">
       <button type="button" class="btn btn-default" data-dismiss="modal">Ver depois</button>
       <button type="button" id="btn-fechar-permanente" class="btn btn-primary" notification_id="{{ $notification->id }}">Não exibir esta mensagem novamente</button>
     </div>
   </div>
   <!-- /.modal-content -->
 </div>
 <!-- /.modal-dialog -->
</div>
<script type="text/javascript">
  function showMessage(){
      $('#modal-msg').modal('show');
      $('#btn-fechar-permanente').on('click', function(){
        $.post('{{ route('notification-viewed')}}', {
          "_token": "{{ csrf_token() }}",
          'id' : $(this).attr('notification_id')
        }).done(function(data){
          console.log(data);
          $('#modal-msg').modal('hide');
        })
      })
  }
</script>
