
@extends('sgd-page')
@section('title', 'SGD')

@section('content_header')
@stop

@section('content2')

  <section class="content">

        <div class="row">
          <div class="col-md-3">

            <!-- Profile Image -->
            <div class="box box-primary">
              <div class="box-body box-profile">

                <!-- <img class="profile-user-img img-responsive img-circle" src="../../dist/img/user4-128x128.jpg" alt="User profile picture"> -->

                <h3 class="profile-username text-center">{{ Auth::user()->name }}</h3>

              </div>
              <!-- /.box-body -->
            </div>
            <!-- /.box -->

            <!-- About Me Box -->
            <div class="box box-primary">
              <div class="box-header with-border">
                <h3 class="box-title">About Me</h3>
              </div>
              <!-- /.box-header -->
              <div class="box-body">
              </div>
              <!-- /.box-body -->
            </div>
            <!-- /.box -->
          </div>
          <!-- /.col -->
          <div class="col-md-9">
            <div class="nav-tabs-custom">
              <ul class="nav nav-tabs">
                <li class="active"><a href="#funcoes" data-toggle="tab" aria-expanded="false">Funções</a></li>
                  <li class=""><a href="#permissions" data-toggle="tab" aria-expanded="true">Permissões</a></li>
              </ul>
              <div class="tab-content">

                <div class="tab-pane active" id="funcoes">
                  <ul>
                    @foreach(Auth::user()->roles as $role)
                      <li><h3>{{ $role->label }}</h3> {{ $role->description }}</li>
                    @endforeach
                  </ul>
                </div>
                <!-- /.tab-pane -->

                <div class="tab-pane row" id="permissions">
                  @forelse($roles as $role)
                    <div class="col-sm-12 col-md-6">
                      <ul>
                        <li><h3>{{ $role->label }} </h3></li>
                        @if($role->label == 'SuperUser')
                          <li>{{ $role->description }}</li>
                        @else
                          @forelse($role->permissions  as $permission)
                            <li>     - {{ $permission->label }}</li>
                          @empty
                          <li>Nenhuma permissão</li>
                          @endforelse
                        @endif
                      </ul>
                    </div>
                  @empty
                    <p> Nenhuma permissão concedida.</p>
                  @endforelse

                </div>
                <!-- /.tab-pane -->

                <div class="tab-pane" id="settings">
                <!-- /.tab-pane -->
                </div>

              </div>
              <!-- /.tab-content -->
            </div>
            <!-- /.nav-tabs-custom -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->

</section>
@stop
