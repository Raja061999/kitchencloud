@extends('layouts.web.web')
@section('main_content')

          <section>
        <div class="container" style="">
          <div class="open_m_icon" style="cursor: pointer" onclick="openNav()">
            &#9776; Menu
          </div>
          <div class="row">
            <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-12 col-sm-12">
              <div id="mySidenav" class="sidenav">
                <div style="padding: 0px 20px 0 20px">
                  <a
                    href="javascript:void(0)"
                    class="closebtn"
                    onclick="closeNav()"
                    >&times;</a
                  >
                  <h3 class="fmenulist">Menu</h3>
                  <ul class="navbar-nav ul_main accordion" id="accordionmenu">
                    <div id="set_sidebarmenu"></div>
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-xxl-9 col-xl-9 col-lg-9 col-md-12 col-sm-12">
              <div class="menu_categorys">
                <div id="set_fmenu_list" class=""></div>


              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- The Modal for menu page -->
      <div class="modal fade" id="menudetails" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content menu_modal_disc">
            <!-- Modal Header -->
            <div class="pos_relative border-0">
              <h3 class="modal-title text-center primary_color">
                Grilled Prawn
              </h3>
              <button
                type="button"
                class="btn cus_close"
                data-bs-dismiss="modal"
              >✕</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body p-0">
              <div class="" id="set_food_detailsnew">
                <div class="container text-white mt-5 p-0">
                  <div class="bokey">
                    <img
                      src="{{asset('web_assets/images/menu/others/bokey.webp')}}"
                      class=""
                      alt=""
                      loading="lazy"
                    />
                  </div>
                  <div class="nuts">
                    <img
                      src="{{asset('web_assets/images/menu/others/nuts.webp')}}"
                      class=""
                      alt=""
                      loading="lazy"
                    />
                  </div>
                  <div class="row mt-3">
                    <div class="col-md-8">
                      <div>
                        <h4 class="primary_color mb-3">Ingredients</h4>
                        <ul class="inherident_pd">
                          <li>
                            <div class="d-flex align-items-center">
                              <div>
                                <img
                                  src="{{asset('web_assets/images/logo/redchili.png')}}"
                                  class="me-2"
                                  alt=""
                                  loading="lazy"
                                />
                              </div>
                              <div>Prawns in the shell, with heads</div>
                            </div>
                          </li>
                          <li>
                            <div class="d-flex align-items-center">
                              <div>
                                <img
                                  src="{{asset('web_assets/images/logo/redchili.png')}}"
                                  class="me-2"
                                />
                              </div>
                              <div>Seafood Seasoning</div>
                            </div>
                          </li>
                          <li>
                            <div class="d-flex align-items-center">
                              <div>
                                <img
                                  src="{{asset('web_assets/images/logo/redchili.png')}}"
                                  class="me-2"
                                  alt=""
                                  loading="lazy"
                                />
                              </div>
                              <div>Lemon juice</div>
                            </div>
                          </li>
                          <li>
                            <div class="d-flex align-items-center">
                              <div>
                                <img
                                  src="{{asset('web_assets/images/logo/redchili.png')}}"
                                  class="me-2"
                                  alt=""
                                  loading="lazy"
                                />
                              </div>
                              <div>Butter</div>
                            </div>
                          </li>
                          <li>
                            <div class="d-flex align-items-center">
                              <div>
                                <img
                                  src="{{asset('web_assets/images/logo/redchili.png')}}"
                                  class="me-2"
                                  alt=""
                                  loading="lazy"
                                />
                              </div>
                              <div>Red Chili Flakes</div>
                            </div>
                          </li>
                          <li>
                            <div class="d-flex align-items-center">
                              <div>
                                <img
                                  src="{{asset('web_assets/images/logo/redchili.png')}}"
                                  class="me-2"
                                  alt=""
                                  loading="lazy"
                                />
                              </div>
                              <div>Garlic</div>
                            </div>
                          </li>
                          <li>
                            <div class="d-flex align-items-center">
                              <div>
                                <img
                                  src="{{asset('web_assets/images/logo/redchili.png')}}"
                                  class="me-2"
                                  alt=""
                                  loading="lazy"
                                />
                              </div>
                              <div>Fresh parsley</div>
                            </div>
                          </li>
                        </ul>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="">
                        <img
                          src="{{asset('web_assets/images/menu/others/mitem1.png')}}"
                          class=" img-fluid"
                          alt=""
                        />
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="w-md-50">
                      <h4 class="primary_color mb-3 mt-3">
                        Cooking techniques
                      </h4>
                      <ul class="inherident_pd">
                        <li>
                          <div class="d-flex align-items-center">
                            <div>
                              <img
                                src="{{asset('web_assets/images/logo/redchili.png')}}"
                                class="me-2"
                                alt=""
                                loading="lazy"
                              />
                            </div>
                            <div>
                              Preheat grill to 180°C for 15 minutes with the lid
                              down.
                            </div>
                          </div>
                        </li>
                        <li>
                          <div class="d-flex align-items-center">
                            <div>
                              <img
                                src="{{asset('web_assets/images/logo/redchili.png')}}"
                                class="me-2"
                                alt=""
                                loading="lazy"
                              />
                            </div>
                            <div>
                              Brush your prawns with a little oil and cook on
                              direct heat for 3 minutes per side flipping once
                              with lid down.
                            </div>
                          </div>
                        </li>
                        <li>
                          <div class="d-flex align-items-center">
                            <div>
                              <img
                                src="{{asset('web_assets/images/logo/redchili.png')}}"
                                class="me-2"
                                alt=""
                                loading="lazy"
                              />
                            </div>
                            <div>
                              Check with a thermometer, once the core
                              temperature reaches 65°C remove and serve hot.
                            </div>
                          </div>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div id="separation_leaf" style="height: 80px"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div id="menu-loader"  class="loading_container ld-active">
          <div class="loading_ctn">
            <img
            src="{{asset('web_assets/images/logo/menuloader.svg')}}"
            alt="menu loader"
          />
        </div>
      </div>
@endsection
