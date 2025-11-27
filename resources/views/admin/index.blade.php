@extends("admin.master")
@section("subtitle",__("keywords.index"))
@section("content")

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="row align-items-center mb-2">
                <div class="col">
                    <h2 class="h5 page-title">{{ __("keywords.welcome") }}</h2>
                </div>
                <div class="col-auto">
                    <form class="form-inline">
                        <div class="form-group d-none d-lg-inline">
                            <label for="reportrange" class="sr-only">{{ __("keywords.date_ranges") }}</label>
                            <div id="reportrange" class="px-2 py-2 text-muted">
                                <span class="small"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="button" class="btn btn-sm"><span
                                    class="fe fe-refresh-ccw fe-16 text-muted"></span></button>
                            <button type="button" class="btn btn-sm mr-2"><span
                                    class="fe fe-filter fe-16 text-muted"></span></button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="mb-2 align-items-center">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="row mt-1 align-items-center">
                            <div class="col-12 col-lg-4 text-left pl-4">
                                <p class="mb-1 small text-muted">{{ __("keywords.balance") }}</p>
                                <span class="h3">$12,600</span>
                                <span class="small text-muted">+20%</span>
                                <span class="fe fe-arrow-up text-success fe-12"></span>
                                <p class="text-muted mt-2">Etiam ultricies nisi vel augue. Curabitur ullamcorper
                                    ultricies nisi. Nam eget dui</p>
                            </div>
                            <div class="col-6 col-lg-2 text-center py-4">
                                <p class="mb-1 small text-muted">{{ __("keywords.today") }}</p>
                                <span class="h3">$2600</span><br />
                                <span class="small text-muted">+20%</span>
                                <span class="fe fe-arrow-up text-success fe-12"></span>
                            </div>
                            <div class="col-6 col-lg-2 text-center py-4 mb-2">
                                <p class="mb-1 small text-muted">{{ __("keywords.goal_value") }}</p>
                                <span class="h3">$260</span><br />
                                <span class="small text-muted">+6%</span>
                                <span class="fe fe-arrow-up text-success fe-12"></span>
                            </div>
                            <div class="col-6 col-lg-2 text-center py-4">
                                <p class="mb-1 small text-muted">{{ __("keywords.completions") }}</p>
                                <span class="h3">26</span><br />
                                <span class="small text-muted">+20%</span>
                                <span class="fe fe-arrow-up text-success fe-12"></span>
                            </div>
                            <div class="col-6 col-lg-2 text-center py-4">
                                <p class="mb-1 small text-muted">{{ __("keywords.conversion") }}</p>
                                <span class="h3">6%</span><br />
                                <span class="small text-muted">-2%</span>
                                <span class="fe fe-arrow-down text-danger fe-12"></span>
                            </div>
                        </div>
                        <div class="chartbox mr-4">
                            <div id="areaChart"></div>
                        </div>
                    </div> <!-- .card-body -->
                </div> <!-- .card -->
            </div>
            <div class="row items-align-baseline">
                <div class="col-md-12 col-lg-4">
                    <div class="card shadow eq-card mb-4">
                        <div class="card-body mb-n3">
                            <div class="row items-align-baseline h-100">
                                <div class="col-md-6 my-3">
                                    <p class="mb-0"><strong
                                            class="mb-0 text-uppercase text-muted">{{ __("keywords.earning") }}</strong></p>
                                    <h3>$2,562</h3>
                                    <p class="text-muted">Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                    </p>
                                </div>
                                <div class="col-md-6 my-4 text-center">
                                    <div lass="chart-box mx-4">
                                        <div id="radialbarWidget"></div>
                                    </div>
                                </div>
                                <div class="col-md-6 border-top py-3">
                                    <p class="mb-1"><strong class="text-muted">{{ __("keywords.cost") }}</strong></p>
                                    <h4 class="mb-0">108</h4>
                                    <p class="small text-muted mb-0"><span>37.7% Last week</span></p>
                                </div>
                                <div class="col-md-6 border-top py-3">
                                    <p class="mb-1"><strong class="text-muted">{{ __("keywords.revenue") }}</strong></p>
                                    <h4 class="mb-0">1168</h4>
                                    <p class="small text-muted mb-0"><span>-18.9% Last week</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-lg-4">
                    <div class="card shadow eq-card mb-4">
                        <div class="card-body">
                            <div class="chart-widget mb-2">
                                <div id="radialbar"></div>
                            </div>
                            <div class="row items-align-center">
                                <div class="col-4 text-center">
                                    <p class="text-muted mb-1">{{ __("keywords.cost") }}</p>
                                    <h6 class="mb-1">$1,823</h6>
                                    <p class="text-muted mb-0">+12%</p>
                                </div>
                                <div class="col-4 text-center">
                                    <p class="text-muted mb-1">{{ __("keywords.revenue") }}</p>
                                    <h6 class="mb-1">$6,830</h6>
                                    <p class="text-muted mb-0">+8%</p>
                                </div>
                                <div class="col-4 text-center">
                                    <p class="text-muted mb-1">{{ __("keywords.earning") }}</p>
                                    <h6 class="mb-1">$4,830</h6>
                                    <p class="text-muted mb-0">+8%</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-lg-4">
                    <div class="card shadow eq-card mb-4">
                        <div class="card-body">
                            <div class="d-flex mt-3 mb-4">
                                <div class="flex-fill pt-2">
                                    <p class="mb-0 text-muted">{{ __("keywords.total") }}</p>
                                    <h4 class="mb-0">108</h4>
                                    <span class="small text-muted">+37.7%</span>
                                </div>
                                <div class="flex-fill chart-box mt-n2">
                                    <div id="barChartWidget"></div>
                                </div>
                            </div>
                            <div class="row border-top">
                                <div class="col-md-6 pt-4">
                                    <h6 class="mb-0">108 <span class="small text-muted">+37.7%</span></h6>
                                    <p class="mb-0 text-muted">{{ __("keywords.cost") }}</p>
                                </div>
                                <div class="col-md-6 pt-4">
                                    <h6 class="mb-0">1168 <span class="small text-muted">-18.9%</span></h6>
                                    <p class="mb-0 text-muted">{{ __("keywords.revenue") }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="row">
                <div class="col-md-12 col-lg-4 mb-4">
                    <div class="card timeline shadow">
                        <div class="card-header">
                            <strong class="card-title">{{ __("keywords.recent_activity") }}</strong>
                            <a class="float-right small text-muted" href="#!">{{ __("keywords.view_all") }}</a>
                        </div>
                        <div class="card-body" data-simplebar
                             style="height:355px; overflow-y: auto; overflow-x: hidden;">
                            <h6 class="text-uppercase text-muted mb-4">{{ __("keywords.today_title") }}</h6>
                            <div class="pb-3 timeline-item item-primary">
                                <div class="pl-5">
                                    <div class="mb-1"><strong>@Brown Asher</strong>
                                        <span class="text-muted small mx-2">Just create new layout Index, form,
                                            table</span><strong>Tiny Admin</strong></div>
                                    <p class="small text-muted">Creative Design <span class="badge badge-light">1h ago</span>
                                    </p>
                                </div>
                            </div>
                            <div class="pb-3 timeline-item item-warning">
                                <div class="pl-5">
                                    <div class="mb-3"><strong>@Hester Nissim</strong>
                                        <span class="text-muted small mx-2">has upload new files to</span><strong>Tiny Admin</strong></div>
                                    <div class="row mb-3">
                                        <div class="col"><img src="{{ asset('admin-assets') }}/assets/products/p1.jpg" alt="..." class="img-fluid rounded"></div>
                                        <div class="col"><img src="{{ asset('admin-assets') }}/assets/products/p2.jpg" alt="..." class="img-fluid rounded"></div>
                                        <div class="col"><img src="{{ asset('admin-assets') }}/assets/products/p3.jpg" alt="..." class="img-fluid rounded"></div>
                                        <div class="col"><img src="{{ asset('admin-assets') }}/assets/products/p4.jpg" alt="..." class="img-fluid rounded"></div>
                                    </div>
                                    <p class="small text-muted">Front-End Development <span class="badge badge-light">1h ago</span>
                                    </p>
                                </div>
                            </div>
                            <h6 class="text-uppercase text-muted mb-4">{{ __("keywords.yesterday_title") }}</h6>
                            <div class="pb-3 timeline-item item-success">
                                <div class="pl-5">
                                    <div class="mb-3"><strong>@Bertha Ball</strong>
                                        <span class="text-muted small mx-2">has commented on</span><strong>Advanced table</strong></div>
                                    <div class="card d-inline-flex mb-2">
                                        <div class="card-body bg-light py-2 px-3"> Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer dignissim nulla eu quam cursus placerat. Vivamus non odio ullamcorper, lacinia ante nec, blandit leo. </div>
                                    </div>
                                    <p class="small text-muted">Back-End Development <span class="badge badge-light">1h ago</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Data Table -->
                <div class="col-md-12 col-lg-8">
                    <div class="card shadow">
                        <div class="card-header">
                            <strong class="card-title">{{ __("keywords.recent_data") }}</strong>
                            <a class="float-right small text-muted" href="#!">{{ __("keywords.view_all") }}</a>
                        </div>
                        <div class="card-body my-n2">
                            <table class="table table-striped table-hover table-borderless">
                                <thead>
                                <tr>
                                    <th>{{ __("keywords.id") }}</th>
                                    <th>{{ __("keywords.name") }}</th>
                                    <th>{{ __("keywords.address") }}</th>
                                    <th>{{ __("keywords.date") }}</th>
                                    <th>{{ __("keywords.action") }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>2474</td>
                                    <th scope="col">Brown, Asher D.</th>
                                    <td>Ap #331-7123 Lobortis Avenue</td>
                                    <td>13/09/2020</td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-sm dropdown-toggle more-vertical"
                                                    type="button" id="dr1" data-toggle="dropdown"
                                                    aria-haspopup="true" aria-expanded="false">
                                                <span class="text-muted sr-only">{{ __("keywords.action") }}</span>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dr1">
                                                <a class="dropdown-item" href="#">{{ __("keywords.edit") }}</a>
                                                <a class="dropdown-item" href="#">{{ __("keywords.remove") }}</a>
                                                <a class="dropdown-item" href="#">{{ __("keywords.assign") }}</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <!-- باقي الصفوف تبقى بنفس الشكل مع ترجمة Action, Edit, Remove, Assign -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div> <!-- row -->
        </div> <!-- col-12 -->
    </div> <!-- row -->
</div> <!-- container-fluid -->

<!-- Notifications Modal -->
<div class="modal fade modal-notif modal-slide" tabindex="-1" role="dialog"
     aria-labelledby="defaultModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="defaultModalLabel">{{ __("keywords.notifications") }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="list-group list-group-flush my-n3">
                    <div class="list-group-item bg-transparent">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="fe fe-box fe-24"></span>
                            </div>
                            <div class="col">
                                <small><strong>{{ __("keywords.package_uploaded") }}</strong></small>
                                <div class="my-0 text-muted small">{{ __("keywords.package_zipped") }}</div>
                                <small class="badge badge-pill badge-light text-muted">1m ago</small>
                            </div>
                        </div>
                    </div>
                    <!-- باقي Notifications بنفس الشكل مع استخدام الكلمات المترجمة -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-block">{{ __("keywords.clear_all") }}</button>
            </div>
        </div>
    </div>
</div>

<!-- Shortcuts Modal -->
<div class="modal fade modal-shortcut modal-slide" tabindex="-1" role="dialog"
     aria-labelledby="defaultModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="defaultModalLabel">{{ __("keywords.shortcuts") }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body px-5">
                <div class="row align-items-center">
                    <div class="col-6 text-center">
                        <div class="squircle bg-success justify-content-center">
                            <i class="fe fe-cpu fe-32 align-self-center text-white"></i>
                        </div>
                        <p>{{ __("keywords.control_area") }}</p>
                    </div>
                    <!-- باقي الاختصارات تبقى بنفس الشكل -->
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
