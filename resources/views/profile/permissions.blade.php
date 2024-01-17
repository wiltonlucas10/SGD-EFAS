
                   <div class="tab-pane" id="permissions">
                     <div class="row">
                       <div class="card col-12">
                         <div class="card-body">
                           <div class="row">
                             @can('alter-roles')
                             <div class="col-12">
                               <a href="{{ route('edit-user', [$user->id]) }}" class="button float-right"><span class="fas fa-edit fa-lg"></span></a>
                             </div>
                             @endcan
                           </div>
                           @forelse($user->roles as $role)
                             <div class="col-sm-12 col-md-6">
                               <ul>
                                 <li><h3>{{ $role->label }} </h3></li>
                                 @if($role->label == 'SuperUser')
                                   <li>{{ $role->description }}</li>
                                 @else
                                   @forelse($role->permissions  as $permission)
                                     <li data-toggle="tooltip" data-placement="left" title="{{ $permission->description }}">     - {{ $permission->label }}</li>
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
                       </div>
                     </div>
                   </div>
