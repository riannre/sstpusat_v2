@extends('layouts.layout')

@section('title', 'Dashboard')

@section('content')
  <div class="card mb-4">
                <h5 class="card-header">Bootstrap modals</h5>
                <div class="card-body">
                  <div class="row gy-3">
                    <!-- Default Modal -->
                    <div class="col-lg-4 col-md-6">
                      <small class="text-light fw-medium">Default</small>
                      <div class="mt-3">
                        <!-- Button trigger modal -->
                        <button
                          type="button"
                          class="btn btn-primary"
                          data-bs-toggle="modal"
                          data-bs-target="#basicModal">
                          Launch modal
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="basicModal" tabindex="-1" aria-hidden="true">
                          <div class="modal-dialog" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel1">Modal title</h5>
                                <button
                                  type="button"
                                  class="btn-close"
                                  data-bs-dismiss="modal"
                                  aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <div class="row">
                                  <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Name</label>
                                    <input type="text" id="nameBasic" class="form-control" placeholder="Enter Name" />
                                  </div>
                                </div>
                                <div class="row g-2">
                                  <div class="col mb-0">
                                    <label for="emailBasic" class="form-label">Email</label>
                                    <input
                                      type="email"
                                      id="emailBasic"
                                      class="form-control"
                                      placeholder="xxxx@xxx.xx" />
                                  </div>
                                  <div class="col mb-0">
                                    <label for="dobBasic" class="form-label">DOB</label>
                                    <input type="date" id="dobBasic" class="form-control" />
                                  </div>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                  Close
                                </button>
                                <button type="button" class="btn btn-primary">Save changes</button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Vertically Centered Modal -->
                    <div class="col-lg-4 col-md-6">
                      <small class="text-light fw-medium">Vertically centered</small>
                      <div class="mt-3">
                        <!-- Button trigger modal -->
                        <button
                          type="button"
                          class="btn btn-primary"
                          data-bs-toggle="modal"
                          data-bs-target="#modalCenter">
                          Launch modal
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="modalCenter" tabindex="-1" aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="modalCenterTitle">Modal title</h5>
                                <button
                                  type="button"
                                  class="btn-close"
                                  data-bs-dismiss="modal"
                                  aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <div class="row">
                                  <div class="col mb-3">
                                    <label for="nameWithTitle" class="form-label">Name</label>
                                    <input
                                      type="text"
                                      id="nameWithTitle"
                                      class="form-control"
                                      placeholder="Enter Name" />
                                  </div>
                                </div>
                                <div class="row g-2">
                                  <div class="col mb-0">
                                    <label for="emailWithTitle" class="form-label">Email</label>
                                    <input
                                      type="email"
                                      id="emailWithTitle"
                                      class="form-control"
                                      placeholder="xxxx@xxx.xx" />
                                  </div>
                                  <div class="col mb-0">
                                    <label for="dobWithTitle" class="form-label">DOB</label>
                                    <input type="date" id="dobWithTitle" class="form-control" />
                                  </div>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                  Close
                                </button>
                                <button type="button" class="btn btn-primary">Save changes</button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Slide from Top Modal -->
                    <div class="col-lg-4 col-md-6">
                      <small class="text-light fw-medium">Slide from Top</small>
                      <div class="mt-3">
                        <!-- Button trigger modal -->
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTop">
                          Launch modal
                        </button>

                        <!-- Modal -->
                        <div class="modal modal-top fade" id="modalTop" tabindex="-1">
                          <div class="modal-dialog">
                            <form class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="modalTopTitle">Modal title</h5>
                                <button
                                  type="button"
                                  class="btn-close"
                                  data-bs-dismiss="modal"
                                  aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <div class="row">
                                  <div class="col mb-3">
                                    <label for="nameSlideTop" class="form-label">Name</label>
                                    <input
                                      type="text"
                                      id="nameSlideTop"
                                      class="form-control"
                                      placeholder="Enter Name" />
                                  </div>
                                </div>
                                <div class="row g-2">
                                  <div class="col mb-0">
                                    <label for="emailSlideTop" class="form-label">Email</label>
                                    <input
                                      type="email"
                                      id="emailSlideTop"
                                      class="form-control"
                                      placeholder="xxxx@xxx.xx" />
                                  </div>
                                  <div class="col mb-0">
                                    <label for="dobSlideTop" class="form-label">DOB</label>
                                    <input type="date" id="dobSlideTop" class="form-control" />
                                  </div>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                  Close
                                </button>
                                <button type="button" class="btn btn-primary">Save</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <hr class="m-0" />
                <div class="card-body">
                  <div class="row gy-3">
                    <!-- Modal with YouTube Video -->
                    <div class="col-lg-4 col-md-6">
                      <small class="text-light fw-medium">YouTube Video</small>
                      <div class="mt-3">
                        <button
                          type="button"
                          class="btn btn-primary"
                          data-bs-toggle="modal"
                          data-bs-target="#youTubeModal"
                          data-theVideo="https://www.youtube.com/embed/EngW7tLk6R8">
                          Launch modal
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="youTubeModal" tabindex="-1" aria-hidden="true">
                          <div class="modal-dialog" role="document">
                            <div class="modal-content">
                              <iframe height="350" src="https://www.youtube.com/embed/EngW7tLk6R8"></iframe>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Toggle Between Modals -->
                    <div class="col-lg-4 col-md-6">
                      <small class="text-light fw-medium">Toggle Between Modals</small>
                      <div class="mt-3">
                        <button
                          type="button"
                          class="btn btn-primary"
                          data-bs-toggle="modal"
                          data-bs-target="#modalToggle">
                          Launch modal
                        </button>

                        <!-- Modal 1-->
                        <div
                          class="modal fade"
                          id="modalToggle"
                          aria-labelledby="modalToggleLabel"
                          tabindex="-1"
                          style="display: none"
                          aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="modalToggleLabel">Modal 1</h5>
                                <button
                                  type="button"
                                  class="btn-close"
                                  data-bs-dismiss="modal"
                                  aria-label="Close"></button>
                              </div>
                              <div class="modal-body">Show a second modal and hide this one with the button below.</div>
                              <div class="modal-footer">
                                <button
                                  class="btn btn-primary"
                                  data-bs-target="#modalToggle2"
                                  data-bs-toggle="modal"
                                  data-bs-dismiss="modal">
                                  Open second modal
                                </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!-- Modal 2-->
                        <div
                          class="modal fade"
                          id="modalToggle2"
                          aria-hidden="true"
                          aria-labelledby="modalToggleLabel2"
                          tabindex="-1">
                          <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="modalToggleLabel2">Modal 2</h5>
                                <button
                                  type="button"
                                  class="btn-close"
                                  data-bs-dismiss="modal"
                                  aria-label="Close"></button>
                              </div>
                              <div class="modal-body">Hide this modal and show the first with the button below.</div>
                              <div class="modal-footer">
                                <button
                                  class="btn btn-primary"
                                  data-bs-target="#modalToggle"
                                  data-bs-toggle="modal"
                                  data-bs-dismiss="modal">
                                  Back to first
                                </button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Fullscreen Modal -->
                    <div class="col-lg-4 col-md-6">
                      <small class="text-light fw-medium">Fullscreen</small>
                      <div class="mt-3">
                        <button
                          type="button"
                          class="btn btn-primary"
                          data-bs-toggle="modal"
                          data-bs-target="#fullscreenModal">
                          Launch modal
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="fullscreenModal" tabindex="-1" aria-hidden="true">
                          <div class="modal-dialog modal-fullscreen" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="modalFullTitle">Modal title</h5>
                                <button
                                  type="button"
                                  class="btn-close"
                                  data-bs-dismiss="modal"
                                  aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <p>
                                  Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac
                                  facilisis in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum
                                  at eros.
                                </p>
                                <p>
                                  Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                  lacus vel augue laoreet rutrum faucibus dolor auctor.
                                </p>
                                <p>
                                  Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                  scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                  auctor fringilla.
                                </p>
                                <p>
                                  Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac
                                  facilisis in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum
                                  at eros.
                                </p>
                                <p>
                                  Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                  lacus vel augue laoreet rutrum faucibus dolor auctor.
                                </p>
                                <p>
                                  Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                  scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                  auctor fringilla.
                                </p>
                                <p>
                                  Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac
                                  facilisis in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum
                                  at eros.
                                </p>
                                <p>
                                  Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                  lacus vel augue laoreet rutrum faucibus dolor auctor.
                                </p>
                                <p>
                                  Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                  scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                  auctor fringilla.
                                </p>
                                <p>
                                  Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac
                                  facilisis in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum
                                  at eros.
                                </p>
                                <p>
                                  Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                  lacus vel augue laoreet rutrum faucibus dolor auctor.
                                </p>
                                <p>
                                  Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                  scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                  auctor fringilla.
                                </p>
                                <p>
                                  Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac
                                  facilisis in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum
                                  at eros.
                                </p>
                                <p>
                                  Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                  lacus vel augue laoreet rutrum faucibus dolor auctor.
                                </p>
                                <p>
                                  Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                  scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                  auctor fringilla.
                                </p>
                                <p>
                                  Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac
                                  facilisis in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum
                                  at eros.
                                </p>
                                <p>
                                  Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                  lacus vel augue laoreet rutrum faucibus dolor auctor.
                                </p>
                                <p>
                                  Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                  scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                  auctor fringilla.
                                </p>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                  Close
                                </button>
                                <button type="button" class="btn btn-primary">Save changes</button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <hr class="m-0" />
                <div class="card-body">
                  <div class="row gy-3">
                    <!-- Modal Sizes -->
                    <div class="col-lg-4 col-md-6">
                      <small class="text-light fw-medium">Sizes</small>
                      <!-- Small Modal -->
                      <div class="modal fade" id="smallModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-sm" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="exampleModalLabel2">Modal title</h5>
                              <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                              <div class="row">
                                <div class="col mb-3">
                                  <label for="nameSmall" class="form-label">Name</label>
                                  <input type="text" id="nameSmall" class="form-control" placeholder="Enter Name" />
                                </div>
                              </div>
                              <div class="row g-2">
                                <div class="col mb-0">
                                  <label class="form-label" for="emailSmall">Email</label>
                                  <input type="email" class="form-control" id="emailSmall" placeholder="xxxx@xxx.xx" />
                                </div>
                                <div class="col mb-0">
                                  <label for="dobSmall" class="form-label">DOB</label>
                                  <input id="dobSmall" type="date" class="form-control" />
                                </div>
                              </div>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                Close
                              </button>
                              <button type="button" class="btn btn-primary">Save changes</button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Large Modal -->
                      <div class="modal fade" id="largeModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="exampleModalLabel3">Modal title</h5>
                              <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                              <div class="row">
                                <div class="col mb-3">
                                  <label for="nameLarge" class="form-label">Name</label>
                                  <input type="text" id="nameLarge" class="form-control" placeholder="Enter Name" />
                                </div>
                              </div>
                              <div class="row g-2">
                                <div class="col mb-0">
                                  <label for="emailLarge" class="form-label">Email</label>
                                  <input type="email" id="emailLarge" class="form-control" placeholder="xxxx@xxx.xx" />
                                </div>
                                <div class="col mb-0">
                                  <label for="dobLarge" class="form-label">DOB</label>
                                  <input type="date" id="dobLarge" class="form-control" />
                                </div>
                              </div>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                Close
                              </button>
                              <button type="button" class="btn btn-primary">Save changes</button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Extra Large Modal -->
                      <div class="modal fade" id="exLargeModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-xl" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="exampleModalLabel4">Modal title</h5>
                              <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                              <div class="row">
                                <div class="col mb-3">
                                  <label for="nameExLarge" class="form-label">Name</label>
                                  <input type="text" id="nameExLarge" class="form-control" placeholder="Enter Name" />
                                </div>
                              </div>
                              <div class="row g-2">
                                <div class="col mb-0">
                                  <label for="emailExLarge" class="form-label">Email</label>
                                  <input
                                    type="email"
                                    id="emailExLarge"
                                    class="form-control"
                                    placeholder="xxxx@xxx.xx" />
                                </div>
                                <div class="col mb-0">
                                  <label for="dobExLarge" class="form-label">DOB</label>
                                  <input type="date" id="dobExLarge" class="form-control" />
                                </div>
                              </div>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                Close
                              </button>
                              <button type="button" class="btn btn-primary">Save changes</button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="demo-inline-spacing">
                        <button
                          type="button"
                          class="btn btn-primary"
                          data-bs-toggle="modal"
                          data-bs-target="#smallModal">
                          Small
                        </button>

                        <button
                          type="button"
                          class="btn btn-primary"
                          data-bs-toggle="modal"
                          data-bs-target="#largeModal">
                          Large
                        </button>

                        <button
                          type="button"
                          class="btn btn-primary"
                          data-bs-toggle="modal"
                          data-bs-target="#exLargeModal">
                          Extra Large
                        </button>
                      </div>
                    </div>

                    <!-- Modal Scroll long content -->
                    <div class="col-lg-4 col-md-3">
                      <small class="text-light fw-medium">Scrolling long content</small>
                      <!-- Modal -->
                      <div class="modal fade" id="modalLong" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="modalLongTitle">Modal title</h5>
                              <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                              <p>
                                Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis
                                in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.
                              </p>
                              <p>
                                Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                lacus vel augue laoreet rutrum faucibus dolor auctor.
                              </p>
                              <p>
                                Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                auctor fringilla.
                              </p>
                              <p>
                                Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis
                                in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.
                              </p>
                              <p>
                                Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                lacus vel augue laoreet rutrum faucibus dolor auctor.
                              </p>
                              <p>
                                Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                auctor fringilla.
                              </p>
                              <p>
                                Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis
                                in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.
                              </p>
                              <p>
                                Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                lacus vel augue laoreet rutrum faucibus dolor auctor.
                              </p>
                              <p>
                                Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                auctor fringilla.
                              </p>
                              <p>
                                Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis
                                in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.
                              </p>
                              <p>
                                Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                lacus vel augue laoreet rutrum faucibus dolor auctor.
                              </p>
                              <p>
                                Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                auctor fringilla.
                              </p>
                              <p>
                                Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis
                                in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.
                              </p>
                              <p>
                                Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                lacus vel augue laoreet rutrum faucibus dolor auctor.
                              </p>
                              <p>
                                Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                auctor fringilla.
                              </p>
                              <p>
                                Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis
                                in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.
                              </p>
                              <p>
                                Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                lacus vel augue laoreet rutrum faucibus dolor auctor.
                              </p>
                              <p>
                                Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                auctor fringilla.
                              </p>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                Close
                              </button>
                              <button type="button" class="btn btn-primary">Save changes</button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Modal -->
                      <div class="modal fade" id="modalScrollable" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="modalScrollableTitle">Modal title</h5>
                              <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                              <p>
                                Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis
                                in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.
                              </p>
                              <p>
                                Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                lacus vel augue laoreet rutrum faucibus dolor auctor.
                              </p>
                              <p>
                                Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                auctor fringilla.
                              </p>
                              <p>
                                Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis
                                in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.
                              </p>
                              <p>
                                Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                lacus vel augue laoreet rutrum faucibus dolor auctor.
                              </p>
                              <p>
                                Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                auctor fringilla.
                              </p>
                              <p>
                                Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis
                                in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.
                              </p>
                              <p>
                                Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                lacus vel augue laoreet rutrum faucibus dolor auctor.
                              </p>
                              <p>
                                Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                auctor fringilla.
                              </p>
                              <p>
                                Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis
                                in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.
                              </p>
                              <p>
                                Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                lacus vel augue laoreet rutrum faucibus dolor auctor.
                              </p>
                              <p>
                                Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                auctor fringilla.
                              </p>
                              <p>
                                Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis
                                in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.
                              </p>
                              <p>
                                Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                lacus vel augue laoreet rutrum faucibus dolor auctor.
                              </p>
                              <p>
                                Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                auctor fringilla.
                              </p>
                              <p>
                                Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis
                                in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.
                              </p>
                              <p>
                                Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis
                                lacus vel augue laoreet rutrum faucibus dolor auctor.
                              </p>
                              <p>
                                Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel
                                scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus
                                auctor fringilla.
                              </p>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                Close
                              </button>
                              <button type="button" class="btn btn-primary">Save changes</button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="demo-inline-spacing">
                        <!-- Button trigger modal -->
                        <button
                          type="button"
                          class="btn btn-primary"
                          data-bs-toggle="modal"
                          data-bs-target="#modalLong">
                          Option 1
                        </button>

                        <!-- Button ModalScrollable -->
                        <button
                          type="button"
                          class="btn btn-primary"
                          data-bs-toggle="modal"
                          data-bs-target="#modalScrollable">
                          Option 2
                        </button>
                      </div>
                    </div>

                    <!-- Modal Backdrop -->
                    <div class="col-lg-4 col-md-3">
                      <small class="text-light fw-medium">Backdrop</small>
                      <div class="mt-3">
                        <!-- Button trigger modal -->
                        <button
                          type="button"
                          class="btn btn-primary"
                          data-bs-toggle="modal"
                          data-bs-target="#backDropModal">
                          Launch modal
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="backDropModal" data-bs-backdrop="static" tabindex="-1">
                          <div class="modal-dialog">
                            <form class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="backDropModalTitle">Modal title</h5>
                                <button
                                  type="button"
                                  class="btn-close"
                                  data-bs-dismiss="modal"
                                  aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <div class="row">
                                  <div class="col mb-3">
                                    <label for="nameBackdrop" class="form-label">Name</label>
                                    <input
                                      type="text"
                                      id="nameBackdrop"
                                      class="form-control"
                                      placeholder="Enter Name" />
                                  </div>
                                </div>
                                <div class="row g-2">
                                  <div class="col mb-0">
                                    <label for="emailBackdrop" class="form-label">Email</label>
                                    <input
                                      type="email"
                                      id="emailBackdrop"
                                      class="form-control"
                                      placeholder="xxxx@xxx.xx" />
                                  </div>
                                  <div class="col mb-0">
                                    <label for="dobBackdrop" class="form-label">DOB</label>
                                    <input type="date" id="dobBackdrop" class="form-control" />
                                  </div>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                  Close
                                </button>
                                <button type="button" class="btn btn-primary">Save</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

               <!-- Extended Modals -->
              <div class="card">
                <h5 class="card-header">Extended Modals</h5>
                <div class="card-body">
                  <div class="row gy-3">
                   
                    <!-- Horizontal Onboarding modals -->
                    <div class="col-lg-4 col-md-6">
                      <small class="text-light fw-medium">Horizontal Onboarding Modals</small>
                      <!-- horizontal slider modal -->
                      <div
                        class="modal-onboarding modal fade animate__animated"
                        id="onboardingHorizontalSlideModal"
                        tabindex="-1"
                        aria-hidden="true">
                        <div class="modal-dialog modal-xl" role="document">
                          <div class="modal-content text-center">
                            <div class="modal-header border-0">
                              <a class="text-muted close-label" href="javascript:void(0);" data-bs-dismiss="modal"
                                >Skip Intro</a
                              >
                              <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close"></button>
                            </div>
                            <div
                              id="modalHorizontalCarouselControls"
                              class="carousel slide pb-4 mb-2"
                              data-bs-interval="false">
                              <div class="carousel-indicators">
                                <button
                                  type="button"
                                  data-bs-target="#modalHorizontalCarouselControls"
                                  data-bs-slide-to="0"
                                  class="active"
                                  aria-current="true"
                                  aria-label="Slide 1"></button>
                                <button
                                  type="button"
                                  data-bs-target="#modalHorizontalCarouselControls"
                                  data-bs-slide-to="1"
                                  aria-label="Slide 2"></button>
                                <button
                                  type="button"
                                  data-bs-target="#modalHorizontalCarouselControls"
                                  data-bs-slide-to="2"
                                  aria-label="Slide 3"></button>
                              </div>
                              <div class="carousel-inner">
                                <div class="carousel-item active">
                                  <div class="onboarding-horizontal">
                                    <div class="onboarding-media">
                                      <img
                                        src="{{ asset('assets') }}/img/illustrations/boy-with-rocket-light.png"
                                        alt="boy-with-rocket-light"
                                        width="273"
                                        class="img-fluid"
                                        data-app-light-img="illustrations/boy-with-rocket-light.png"
                                        data-app-dark-img="illustrations/boy-with-rocket-dark.png" />
                                    </div>
                                    <div class="onboarding-content">
                                      <h4 class="onboarding-title text-body">Example Request Information</h4>
                                      <div class="onboarding-info">
                                        In this example you can see a form where you can request some additional
                                        information from the customer when they land on the app page.
                                      </div>
                                      <form>
                                        <div class="row">
                                          <div class="col-sm-6">
                                            <div class="mb-3">
                                              <label for="nameEx4" class="form-label">Your Full Name</label>
                                              <input
                                                class="form-control"
                                                placeholder="Enter your full name..."
                                                type="text"
                                                value=""
                                                tabindex="0"
                                                id="nameEx4" />
                                            </div>
                                          </div>
                                          <div class="col-sm-6">
                                            <div class="mb-3">
                                              <label for="roleEx4" class="form-label">Your Role</label>
                                              <select class="form-select" tabindex="0" id="roleEx4">
                                                <option>Web Developer</option>
                                                <option>Business Owner</option>
                                                <option>Other</option>
                                              </select>
                                            </div>
                                          </div>
                                        </div>
                                      </form>
                                    </div>
                                  </div>
                                </div>
                                <div class="carousel-item">
                                  <div class="onboarding-horizontal">
                                    <div class="onboarding-media">
                                      <img
                                        src="{{ asset('assets') }}/img/illustrations/girl-doing-yoga-light.png"
                                        alt="boy-with-rocket-light"
                                        width="273"
                                        class="img-fluid"
                                        data-app-light-img="illustrations/girl-doing-yoga-light.png"
                                        data-app-dark-img="illustrations/girl-doing-yoga-dark.png" />
                                    </div>
                                    <div class="onboarding-content">
                                      <h4 class="onboarding-title text-body">Example Request Information</h4>
                                      <div class="onboarding-info">
                                        In this example you can see a form where you can request some additional
                                        information from the customer when they land on the app page.
                                      </div>
                                      <form>
                                        <div class="row">
                                          <div class="col-sm-6">
                                            <div class="mb-3">
                                              <label for="nameEx5" class="form-label">Your Full Name</label>
                                              <input
                                                class="form-control"
                                                placeholder="Enter your full name..."
                                                type="text"
                                                value=""
                                                tabindex="0"
                                                id="nameEx5" />
                                            </div>
                                          </div>
                                          <div class="col-sm-6">
                                            <div class="mb-3">
                                              <label for="roleEx5" class="form-label">Your Role</label>
                                              <select class="form-select" tabindex="0" id="roleEx5">
                                                <option>Web Developer</option>
                                                <option>Business Owner</option>
                                                <option>Other</option>
                                              </select>
                                            </div>
                                          </div>
                                        </div>
                                      </form>
                                    </div>
                                  </div>
                                </div>
                                <div class="carousel-item">
                                  <div class="onboarding-horizontal">
                                    <div class="onboarding-media">
                                      <img
                                        src="{{ asset('assets') }}/img/illustrations/boy-with-laptop-light.png"
                                        alt="boy-with-laptop-light"
                                        width="273"
                                        class="img-fluid"
                                        data-app-light-img="illustrations/boy-with-laptop-light.png"
                                        data-app-dark-img="illustrations/boy-with-laptop-dark.png" />
                                    </div>
                                    <div class="onboarding-content">
                                      <h4 class="onboarding-title text-body">Example Request Information</h4>
                                      <div class="onboarding-info">
                                        In this example you can see a form where you can request some additional
                                        information from the customer when they land on the app page.
                                      </div>
                                      <form>
                                        <div class="row">
                                          <div class="col-sm-6">
                                            <div class="mb-3">
                                              <label for="nameEx6" class="form-label">Your Full Name</label>
                                              <input
                                                class="form-control"
                                                placeholder="Enter your full name..."
                                                type="text"
                                                value=""
                                                tabindex="0"
                                                id="nameEx6" />
                                            </div>
                                          </div>
                                          <div class="col-sm-6">
                                            <div class="mb-3">
                                              <label for="roleEx6" class="form-label">Your Role</label>
                                              <select class="form-select" tabindex="0" id="roleEx6">
                                                <option>Web Developer</option>
                                                <option>Business Owner</option>
                                                <option>Other</option>
                                              </select>
                                            </div>
                                          </div>
                                        </div>
                                      </form>
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <a
                                class="carousel-control-prev"
                                href="#modalHorizontalCarouselControls"
                                role="button"
                                data-bs-slide="prev">
                                <i class="ti ti-chevrons-left me-2"></i><span>Previous</span>
                              </a>
                              <a
                                class="carousel-control-next"
                                href="#modalHorizontalCarouselControls"
                                role="button"
                                data-bs-slide="next">
                                <span>Next</span><i class="ti ti-chevrons-right ms-2"></i>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!--/ horizontal slider modal -->

                      <!-- Form with Image horizontal Modal -->
                     
                      <!--/ Form with Image horizontal Modal -->
                      <div class="demo-inline-spacing">
                        <!-- horizontal slider modal -->
                        <button
                          type="button"
                          class="btn btn-primary"
                          data-bs-toggle="modal"
                          data-bs-target="#onboardingHorizontalSlideModal">
                          Multistep Slider modal
                        </button>

                      </div>
                    </div>

                    <!-- Transparent Modal -->
                    <div class="col-lg-4 col-md-6">
                      <small class="text-light fw-medium">Transparent Modal</small>
                      <div class="mt-3">
                        <button
                          type="button"
                          class="btn btn-primary"
                          data-bs-toggle="modal"
                          data-bs-target="#modals-transparent">
                          Show
                        </button>

                        <!-- Modal template -->
                        <div class="modal modal-transparent fade" id="modals-transparent" tabindex="-1">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-body">
                                <a
                                  href="javascript:void(0);"
                                  class="btn-close text-white"
                                  data-bs-dismiss="modal"
                                  aria-label="Close"></a>
                                <p class="text-white text-large fw-light mb-3">Subscribe to get latest updates</p>
                                <div class="input-group input-group-lg mb-3">
                                  <input
                                    type="text"
                                    class="form-control bg-white border-0"
                                    placeholder="Your email"
                                    aria-describedby="subscribe" />
                                  <button class="btn btn-primary" type="button" id="subscribe">Subscribe</button>
                                </div>
                                <div class="text-start text-white">We won't share your email address</div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!--/ Extended Modals -->

      <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="py-3 mb-4"><span class="text-muted fw-light">Extended UI /</span> SweetAlert2</h4>

        <div class="row">

          <!-- Types section -->
          <div class="col-12 mb-4">
            <div class="card">
              <h5 class="card-header">Types</h5>
              <div class="card-body">
                <span> Use <code>icon</code> parameter to create a alert with type. </span>
                <div class="demo-inline-spacing">
                  <button type="button" class="btn btn-success" id="type-success">Success</button>
                  <button type="button" class="btn btn-info" id="type-info">Info</button>
                  <button type="button" class="btn btn-warning" id="type-warning">Warning</button>
                  <button type="button" class="btn btn-danger" id="type-error">Error</button>
                  <button type="button" class="btn btn-secondary" id="type-question">Question</button>
                </div>
              </div>
            </div>
          </div>
          <!-- /Types section -->

          <!-- Options section -->
          <div class="col-12 mb-4">
            <div class="card">
              <h5 class="card-header">Options</h5>
              <div class="card-body">
                <div class="demo-inline-spacing">
                  <button type="button" class="btn btn-primary" id="auto-close">Auto Close</button>
                  <button type="button" class="btn btn-primary" id="progress-steps">Progress Steps</button>
                </div>
              </div>
            </div>
          </div>
          <!-- /Options section -->

          <!-- Confirm option section -->
          <div class="col-12">
            <div class="card">
              <h5 class="card-header">Confirm Options</h5>
              <div class="card-body">
                <div class="row g-2">
                  <div class="col-md-6 col-sm-12">
                    <p>Confirm Button Action</p>
                    <button type="button" class="btn btn-primary" id="confirm-text">Alert</button>
                  </div>
                  <div class="col-md-6 col-sm-12">
                    <p>Confirm & Cancel Button Action</p>
                    <button type="button" class="btn btn-primary" id="confirm-color">Alert</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- /Confirm option section -->
        </div>
      </div>

      <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="py-3 mb-4"><span class="text-muted fw-light">Select</span></h4>
 <!-- Typeahead -->
                <div class="col-12">
                  <div class="card mb-4">
                    <h5 class="card-header">Typeahead</h5>
                    <div class="card-body">
                      <div class="row">
                        <!-- Basic -->
                        <div class="col-md-6 mb-4">
                          <label for="TypeaheadBasic" class="form-label">Basic</label>
                          <input
                            id="TypeaheadBasic"
                            class="form-control typeahead"
                            type="text"
                            autocomplete="off"
                            placeholder="Enter states from USA" />
                        </div>
                        <!-- Bloodhound -->
                        <div class="col-md-6 mb-4">
                          <label for="TypeaheadBloodHound" class="form-label">BloodHound (Suggestion Engine)</label>
                          <input
                            id="TypeaheadBloodHound"
                            class="form-control typeahead-bloodhound"
                            type="text"
                            autocomplete="off"
                            placeholder="Enter states from USA" />
                        </div>
                        <!-- Prefetch -->
                        <div class="col-md-6 mb-4">
                          <label for="TypeaheadPrefetch" class="form-label">Prefetch</label>
                          <input
                            id="TypeaheadPrefetch"
                            class="form-control typeahead-prefetch"
                            type="text"
                            autocomplete="off"
                            placeholder="Enter states from USA" />
                        </div>
                        <!-- Default Suggestions -->
                        <div class="col-md-6 mb-4">
                          <label for="TypeaheadSuggestions" class="form-label">Default Suggestions</label>
                          <input
                            id="TypeaheadSuggestions"
                            class="form-control typeahead-default-suggestions"
                            type="text"
                            autocomplete="off" />
                        </div>
                        <!-- Custom Template -->
                        <div class="col-md-6 mb-4 mb-md-0">
                          <label for="TypeaheadCustom" class="form-label">Custom Template</label>
                          <input
                            id="TypeaheadCustom"
                            class="form-control typeahead-custom-template"
                            type="text"
                            autocomplete="off"
                            placeholder="Search For Oscar Winner" />
                        </div>
                        <!-- Multiple Datasets -->
                        <div class="col-md-6">
                          <label for="TypeaheadMultipleDataset" class="form-label">Multiple Datasets</label>
                          <input
                            id="TypeaheadMultipleDataset"
                            class="form-control typeahead-multi-datasets"
                            type="text"
                            autocomplete="off" />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /Typeahead -->

                <!-- Bootstrap Select -->
                <div class="col-12">
                  <div class="card">
                    <h5 class="card-header">Bootstrap Select</h5>
                    <div class="card-body">
                      <div class="row">
                        <!-- Basic -->
                        <div class="col-md-6 mb-4">
                          <label for="selectpickerBasic" class="form-label">Basic</label>
                          <select id="selectpickerBasic" class="selectpicker w-100" data-style="btn-default">
                            <option>Rocky</option>
                            <option>Pulp Fiction</option>
                            <option>The Godfather</option>
                          </select>
                        </div>
                        <!-- Group -->
                        <div class="col-md-6 mb-4">
                          <label for="selectpickerGroups" class="form-label">Groups</label>
                          <select id="selectpickerGroups" class="selectpicker w-100" data-style="btn-default">
                            <optgroup label="Movies">
                              <option>Rocky</option>
                              <option>Pulp Fiction</option>
                              <option>The Godfather</option>
                            </optgroup>
                            <optgroup label="Series">
                              <option>Breaking Bad</option>
                              <option>Black Mirror</option>
                              <option>Money Heist</option>
                            </optgroup>
                          </select>
                        </div>
                        <!-- Multiple -->
                        <div class="col-md-6 mb-4">
                          <label for="selectpickerMultiple" class="form-label">Multiple</label>
                          <select
                            id="selectpickerMultiple"
                            class="selectpicker w-100"
                            data-style="btn-default"
                            multiple
                            data-icon-base="ti"
                            data-tick-icon="ti-check text-white">
                            <option>Rocky</option>
                            <option>Pulp Fiction</option>
                            <option>The Godfather</option>
                          </select>
                        </div>
                        <!-- Live Search -->
                        <div class="col-md-6 mb-4">
                          <label for="selectpickerLiveSearch" class="form-label">Live Search</label>
                          <select
                            id="selectpickerLiveSearch"
                            class="selectpicker w-100"
                            data-style="btn-default"
                            data-live-search="true">
                            <option data-tokens="ketchup mustard">Hot Dog, Fries and a Soda</option>
                            <option data-tokens="mustard">Burger, Shake and a Smile</option>
                            <option data-tokens="frosting">Sugar, Spice and all things nice</option>
                          </select>
                        </div>
                        <!-- Icons -->
                        <div class="col-md-6 mb-4">
                          <label for="selectpickerIcons" class="form-label">Icons</label>
                          <select
                            class="selectpicker w-100 show-tick"
                            id="selectpickerIcons"
                            data-icon-base="ti"
                            data-tick-icon="ti-check"
                            data-style="btn-default">
                            <option data-icon="ti ti-brand-instagram">Instagram</option>
                            <option data-icon="ti ti-brand-pinterest">Pinterest</option>
                            <option data-icon="ti ti-brand-twitch">Twitch</option>
                          </select>
                        </div>
                        <!-- Subtext -->
                        <div class="col-md-6 mb-4">
                          <label for="selectpickerSubtext" class="form-label">Subtext</label>
                          <select
                            id="selectpickerSubtext"
                            class="selectpicker w-100"
                            data-style="btn-default"
                            data-show-subtext="true">
                            <option data-subtext="Framework">React</option>
                            <option data-subtext="Styles">Sass</option>
                            <option data-subtext="Markup">HTML</option>
                          </select>
                        </div>
                        <!-- Selection Limit -->
                        <div class="col-md-6 mb-4">
                          <label for="selectpickerSelection" class="form-label">Selection Limit</label>
                          <select
                            id="selectpickerSelection"
                            class="selectpicker w-100"
                            data-style="btn-default"
                            multiple
                            data-max-options="2">
                            <option>Rocky</option>
                            <option>Pulp Fiction</option>
                            <option>The Godfather</option>
                          </select>
                        </div>
                        <!-- Select / Deselect All -->
                        <div class="col-md-6 mb-4">
                          <label for="selectpickerSelectDeselect" class="form-label">Select / Deselect All</label>
                          <select
                            id="selectpickerSelectDeselect"
                            class="selectpicker w-100"
                            data-style="btn-default"
                            multiple
                            data-actions-box="true">
                            <option>Rocky</option>
                            <option>Pulp Fiction</option>
                            <option>The Godfather</option>
                          </select>
                        </div>
                        <!-- Divider -->
                        <div class="col-md-6 mb-4">
                          <label for="selectpickerDivider" class="form-label">Divider</label>
                          <select id="selectpickerDivider" class="selectpicker w-100" data-style="btn-default">
                            <option>Rocky</option>
                            <option data-divider="true">divider</option>
                            <option>Pulp Fiction</option>
                            <option>The Godfather</option>
                          </select>
                        </div>
                        <!-- Header -->
                        <div class="col-md-6 mb-4">
                          <label for="selectpickerHeader" class="form-label">Header</label>
                          <select
                            id="selectpickerHeader"
                            class="selectpicker w-100"
                            data-style="btn-default"
                            data-header="Select a Movie">
                            <option>Rocky</option>
                            <option>Pulp Fiction</option>
                            <option>The Godfather</option>
                          </select>
                        </div>
                        <!-- Disabled -->
                        <div class="col-md-6 mb-4 mb-md-0">
                          <label for="selectpickerDisabled" class="form-label">Disabled</label>
                          <select
                            id="selectpickerDisabled"
                            class="selectpicker w-100"
                            data-style="btn-default"
                            disabled>
                            <option>Rocky</option>
                            <option>Pulp Fiction</option>
                            <option>The Godfather</option>
                          </select>
                        </div>
                        <!-- Disabled Options -->
                        <div class="col-md-6">
                          <label for="selectpickerDisabledOptions" class="form-label">Disabled Options</label>
                          <select id="selectpickerDisabledOptions" class="selectpicker w-100" data-style="btn-default">
                            <option>Rocky</option>
                            <option disabled>Pulp Fiction</option>
                            <option>The Godfather</option>
                          </select>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /Bootstrap Select -->

                <!-- With Buttons -->
              <div class="card mb-4">
                <h5 class="card-header">With Buttons</h5>
                <div class="card-body">
                  <div class="demo-inline-spacing">
                    <button class="btn btn-icon btn-primary" type="button" disabled>
                      <span class="spinner-border" role="status" aria-hidden="true"></span>
                      <span class="visually-hidden">Loading...</span>
                    </button>
                    <button class="btn btn-primary" type="button" disabled>
                      <span class="spinner-border me-1" role="status" aria-hidden="true"></span>
                      Loading...
                    </button>
                    <button class="btn btn-icon btn-primary" type="button" disabled>
                      <span class="spinner-grow" role="status" aria-hidden="true"></span>
                      <span class="visually-hidden">Loading...</span>
                    </button>
                    <button class="btn btn-primary" type="button" disabled>
                      <span class="spinner-grow me-1" role="status" aria-hidden="true"></span>
                      Loading...
                    </button>
                  </div>
                </div>
              </div>
              <!--/ With Buttons -->

              <!-- SpinKit -->
              <div class="card">
                <h5 class="card-header">SpinKit</h5>
                <div class="card-body demo-vertical-spacing-lg demo-only-element px-5">
                  <div class="row py-sm-4 gy-3 gy-sm-0">
                    <div class="col">
                      <!-- Plane -->
                      <div class="sk-plane sk-primary"></div>
                    </div>
                    <div class="col">
                      <!-- Chase -->
                      <div class="sk-chase sk-primary">
                        <div class="sk-chase-dot"></div>
                        <div class="sk-chase-dot"></div>
                        <div class="sk-chase-dot"></div>
                        <div class="sk-chase-dot"></div>
                        <div class="sk-chase-dot"></div>
                        <div class="sk-chase-dot"></div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Bounce -->
                      <div class="sk-bounce sk-primary">
                        <div class="sk-bounce-dot"></div>
                        <div class="sk-bounce-dot"></div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Wave -->
                      <div class="sk-wave sk-primary">
                        <div class="sk-wave-rect"></div>
                        <div class="sk-wave-rect"></div>
                        <div class="sk-wave-rect"></div>
                        <div class="sk-wave-rect"></div>
                        <div class="sk-wave-rect"></div>
                      </div>
                    </div>
                  </div>

                  <div class="row py-sm-4 gy-3 gy-sm-0">
                    <div class="col">
                      <!-- Pluse -->
                      <div class="sk-pulse sk-primary"></div>
                    </div>
                    <div class="col">
                      <!-- Swing -->
                      <div class="sk-swing sk-primary">
                        <div class="sk-swing-dot"></div>
                        <div class="sk-swing-dot"></div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Circle -->
                      <div class="sk-circle sk-primary">
                        <div class="sk-circle-dot"></div>
                        <div class="sk-circle-dot"></div>
                        <div class="sk-circle-dot"></div>
                        <div class="sk-circle-dot"></div>
                        <div class="sk-circle-dot"></div>
                        <div class="sk-circle-dot"></div>
                        <div class="sk-circle-dot"></div>
                        <div class="sk-circle-dot"></div>
                        <div class="sk-circle-dot"></div>
                        <div class="sk-circle-dot"></div>
                        <div class="sk-circle-dot"></div>
                        <div class="sk-circle-dot"></div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Circle Fade -->
                      <div class="sk-circle-fade sk-primary">
                        <div class="sk-circle-fade-dot"></div>
                        <div class="sk-circle-fade-dot"></div>
                        <div class="sk-circle-fade-dot"></div>
                        <div class="sk-circle-fade-dot"></div>
                        <div class="sk-circle-fade-dot"></div>
                        <div class="sk-circle-fade-dot"></div>
                        <div class="sk-circle-fade-dot"></div>
                        <div class="sk-circle-fade-dot"></div>
                        <div class="sk-circle-fade-dot"></div>
                        <div class="sk-circle-fade-dot"></div>
                        <div class="sk-circle-fade-dot"></div>
                        <div class="sk-circle-fade-dot"></div>
                      </div>
                    </div>
                  </div>

                  <div class="row py-sm-4 gy-3 gy-sm-0">
                    <div class="col">
                      <!-- Grid -->
                      <div class="sk-grid sk-primary">
                        <div class="sk-grid-cube"></div>
                        <div class="sk-grid-cube"></div>
                        <div class="sk-grid-cube"></div>
                        <div class="sk-grid-cube"></div>
                        <div class="sk-grid-cube"></div>
                        <div class="sk-grid-cube"></div>
                        <div class="sk-grid-cube"></div>
                        <div class="sk-grid-cube"></div>
                        <div class="sk-grid-cube"></div>
                      </div>
                    </div>
                    <div class="col">
                      <!-- Fold -->
                      <div class="sk-fold sk-primary">
                        <div class="sk-fold-cube"></div>
                        <div class="sk-fold-cube"></div>
                        <div class="sk-fold-cube"></div>
                        <div class="sk-fold-cube"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- SpinKit -->

               <!-- Toastr Demo -->
              <div class="card">
                <h5 class="card-header">Toastr</h5>
                <div class="card-body">
                  <div class="row">
                    <div class="col-lg-6 col-xl-3">
                      <div class="mb-3">
                        <label class="form-label" for="title">Title</label>
                        <input id="title" type="text" class="form-control" placeholder="Enter a title ..." />
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="message">Message</label>
                        <textarea
                          class="form-control"
                          id="message"
                          rows="3"
                          placeholder="Enter a message ..."
                          spellcheck="false"></textarea>
                      </div>
                      <div class="mb-3">
                        <div class="form-check">
                          <input id="closeButton" class="form-check-input" type="checkbox" value="checked" />
                          <label class="form-check-label" for="closeButton">Close Button</label>
                        </div>
                        <div class="form-check">
                          <input
                            id="addBehaviorOnToastClick"
                            class="form-check-input"
                            type="checkbox"
                            value="checked" />
                          <label class="form-check-label" for="addBehaviorOnToastClick"
                            >Add behavior on toast click</label
                          >
                        </div>
                        <div class="form-check">
                          <input id="debugInfo" class="form-check-input" type="checkbox" value="checked" />
                          <label class="form-check-label" for="debugInfo">Debug</label>
                        </div>
                        <div class="form-check">
                          <input id="progressBar" class="form-check-input" type="checkbox" value="checked" />
                          <label class="form-check-label" for="progressBar">Progress Bar</label>
                        </div>
                        <div class="form-check">
                          <input id="preventDuplicates" class="form-check-input" type="checkbox" value="checked" />
                          <label class="form-check-label" for="preventDuplicates">Prevent Duplicates</label>
                        </div>
                        <div class="form-check">
                          <input id="addClear" class="form-check-input" type="checkbox" value="checked" />
                          <label class="form-check-label" for="addClear"
                            >Add button to force clearing a toast, ignoring focus</label
                          >
                        </div>
                        <div class="form-check">
                          <input id="newestOnTop" class="form-check-input" type="checkbox" value="checked" />
                          <label class="form-check-label" for="newestOnTop">Newest on top</label>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 col-xl-3">
                      <div class="mb-3" id="toastTypeGroup">
                        <label class="form-label">Toast Type</label>
                        <div class="form-check">
                          <input
                            type="radio"
                            id="successRadio"
                            name="toastsRadio"
                            class="form-check-input"
                            checked
                            value="success" />
                          <label class="form-check-label" for="successRadio">Success</label>
                        </div>
                        <div class="form-check">
                          <input type="radio" id="infoRadio" name="toastsRadio" class="form-check-input" value="info" />
                          <label class="form-check-label" for="infoRadio">Info</label>
                        </div>
                        <div class="form-check">
                          <input
                            type="radio"
                            id="warningRadio"
                            name="toastsRadio"
                            class="form-check-input"
                            value="warning" />
                          <label class="form-check-label" for="warningRadio">Warning</label>
                        </div>
                        <div class="form-check">
                          <input
                            type="radio"
                            id="errorRadio"
                            name="toastsRadio"
                            class="form-check-input"
                            value="error" />
                          <label class="form-check-label" for="errorRadio">Error</label>
                        </div>
                      </div>
                      <div class="mb-3" id="positionGroup">
                        <label class="form-label">Position</label>
                        <div class="form-check">
                          <input
                            type="radio"
                            id="topRightRadio"
                            name="positionsRadio"
                            class="form-check-input"
                            value="toast-top-right" />
                          <label class="form-check-label" for="topRightRadio">Top Right</label>
                        </div>
                        <div class="form-check">
                          <input
                            type="radio"
                            id="bottomRightRadio"
                            name="positionsRadio"
                            class="form-check-input"
                            value="toast-bottom-right" />
                          <label class="form-check-label" for="bottomRightRadio">Bottom Right</label>
                        </div>
                        <div class="form-check">
                          <input
                            type="radio"
                            id="bottomLeftRadio"
                            name="positionsRadio"
                            class="form-check-input"
                            value="toast-bottom-left" />
                          <label class="form-check-label" for="bottomLeftRadio">Bottom Left</label>
                        </div>
                        <div class="form-check">
                          <input
                            type="radio"
                            id="topLeftRadio"
                            name="positionsRadio"
                            class="form-check-input"
                            value="toast-top-left" />
                          <label class="form-check-label" for="topLeftRadio">Top Left</label>
                        </div>
                        <div class="form-check">
                          <input
                            type="radio"
                            id="topFullWidthRadio"
                            name="positionsRadio"
                            class="form-check-input"
                            value="toast-top-full-width" />
                          <label class="form-check-label" for="topFullWidthRadio">Top Full Width</label>
                        </div>
                        <div class="form-check">
                          <input
                            type="radio"
                            id="bottomFullWidthRadio"
                            name="positionsRadio"
                            class="form-check-input"
                            value="toast-bottom-full-width" />
                          <label class="form-check-label" for="bottomFullWidthRadio">Bottom Full Width</label>
                        </div>
                        <div class="form-check">
                          <input
                            type="radio"
                            id="topCenterRadio"
                            name="positionsRadio"
                            class="form-check-input"
                            value="toast-top-center" />
                          <label class="form-check-label" for="topCenterRadio">Top Center</label>
                        </div>
                        <div class="form-check">
                          <input
                            type="radio"
                            id="bottomCenterRadio"
                            name="positionsRadio"
                            class="form-check-input"
                            value="toast-bottom-center" />
                          <label class="form-check-label" for="bottomCenterRadio">Bottom Center</label>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 col-xl-3">
                      <div class="mb-3">
                        <label class="form-label" for="showEasing">Show Easing</label>
                        <input
                          id="showEasing"
                          type="text"
                          class="form-control"
                          placeholder="swing, linear"
                          value="swing" />
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="hideEasing">Hide Easing</label>
                        <input
                          id="hideEasing"
                          type="text"
                          class="form-control"
                          placeholder="swing, linear"
                          value="linear" />
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="showMethod">Show Method</label>
                        <input
                          id="showMethod"
                          type="text"
                          class="form-control"
                          placeholder="show, fadeIn, slideDown"
                          value="fadeIn" />
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="hideMethod">Hide Method</label>
                        <input
                          id="hideMethod"
                          type="text"
                          class="form-control"
                          placeholder="hide, fadeOut, slideUp"
                          value="fadeOut" />
                      </div>
                    </div>
                    <div class="col-lg-6 col-xl-3">
                      <div class="mb-3 kt-form__grou">
                        <label class="form-label" for="showDuration">Show Duration</label>
                        <input id="showDuration" type="text" class="form-control" placeholder="ms" value="300" />
                      </div>
                      <div class="mb-3 kt-form__grou">
                        <label class="form-label" for="hideDuration">Hide Duration</label>
                        <input id="hideDuration" type="text" class="form-control" placeholder="ms" value="1000" />
                      </div>
                      <div class="mb-3 kt-form__grou">
                        <label class="form-label" for="timeOut">Time out</label>
                        <input id="timeOut" type="text" class="form-control" placeholder="ms" value="5000" />
                      </div>
                      <div class="mb-3 kt-form__grou">
                        <label class="form-label" for="extendedTimeOut">Extended time out</label>
                        <input id="extendedTimeOut" class="form-control" type="text" placeholder="ms" value="1000" />
                      </div>
                    </div>
                  </div>
                  <hr />

                  <a href="javascript:;" class="btn btn-primary mb-1" id="showtoast">Show Toast</a>
                  <a href="javascript:;" class="btn btn-danger mb-1" id="cleartoasts">Clear Toasts</a>
                  <a href="javascript:;" class="btn btn-danger mb-1" id="clearlasttoast">Clear Last Toast</a>
                </div>
              </div>
              <!--/ Toastr Demo -->

              <h5 class="mt-4">Accordion</h5>
              <div class="row">
                <div class="col-md mb-4 mb-md-2">
                  <small class="text-light fw-medium">Basic Accordion</small>
                  <div class="accordion mt-3" id="accordionExample">
                    <div class="card accordion-item active">
                      <h2 class="accordion-header" id="headingOne">
                        <button
                          type="button"
                          class="accordion-button"
                          data-bs-toggle="collapse"
                          data-bs-target="#accordionOne"
                          aria-expanded="true"
                          aria-controls="accordionOne">
                          Accordion Item 1
                        </button>
                      </h2>

                      <div
                        id="accordionOne"
                        class="accordion-collapse collapse show"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. Sesame snaps icing
                          marzipan gummi bears macaroon dragée danish caramels powder. Bear claw dragée pastry topping
                          soufflé. Wafer gummi bears marshmallow pastry pie.
                        </div>
                      </div>
                    </div>
                    <div class="card accordion-item">
                      <h2 class="accordion-header" id="headingTwo">
                        <button
                          type="button"
                          class="accordion-button collapsed"
                          data-bs-toggle="collapse"
                          data-bs-target="#accordionTwo"
                          aria-expanded="false"
                          aria-controls="accordionTwo">
                          Accordion Item 2
                        </button>
                      </h2>
                      <div
                        id="accordionTwo"
                        class="accordion-collapse collapse"
                        aria-labelledby="headingTwo"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          Dessert ice cream donut oat cake jelly-o pie sugar plum cheesecake. Bear claw dragée oat cake
                          dragée ice cream halvah tootsie roll. Danish cake oat cake pie macaroon tart donut gummies.
                          Jelly beans candy canes carrot cake. Fruitcake chocolate chupa chups.
                        </div>
                      </div>
                    </div>
                    <div class="card accordion-item">
                      <h2 class="accordion-header" id="headingThree">
                        <button
                          type="button"
                          class="accordion-button collapsed"
                          data-bs-toggle="collapse"
                          data-bs-target="#accordionThree"
                          aria-expanded="false"
                          aria-controls="accordionThree">
                          Accordion Item 3
                        </button>
                      </h2>
                      <div
                        id="accordionThree"
                        class="accordion-collapse collapse"
                        aria-labelledby="headingThree"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          Oat cake toffee chocolate bar jujubes. Marshmallow brownie lemon drops cheesecake. Bonbon
                          gingerbread marshmallow sweet jelly beans muffin. Sweet roll bear claw candy canes oat cake
                          dragée caramels. Ice cream wafer danish cookie caramels muffin.
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md">
                  <small class="text-light fw-medium">Accordion Without Arrow</small>
                  <div id="accordionIcon" class="accordion mt-3 accordion-without-arrow">
                    <div class="accordion-item card">
                      <h2 class="accordion-header text-body d-flex justify-content-between" id="accordionIconOne">
                        <button
                          type="button"
                          class="accordion-button collapsed"
                          data-bs-toggle="collapse"
                          data-bs-target="#accordionIcon-1"
                          aria-controls="accordionIcon-1">
                          Accordion Item 1
                        </button>
                      </h2>

                      <div id="accordionIcon-1" class="accordion-collapse collapse" data-bs-parent="#accordionIcon">
                        <div class="accordion-body">
                          Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. Sesame snaps icing
                          marzipan gummi bears macaroon dragée danish caramels powder. Bear claw dragée pastry topping
                          soufflé. Wafer gummi bears marshmallow pastry pie.
                        </div>
                      </div>
                    </div>

                    <div class="accordion-item card">
                      <h2 class="accordion-header text-body d-flex justify-content-between" id="accordionIconTwo">
                        <button
                          type="button"
                          class="accordion-button collapsed"
                          data-bs-toggle="collapse"
                          data-bs-target="#accordionIcon-2"
                          aria-controls="accordionIcon-2">
                          Accordion Item 2
                        </button>
                      </h2>
                      <div id="accordionIcon-2" class="accordion-collapse collapse" data-bs-parent="#accordionIcon">
                        <div class="accordion-body">
                          Dessert ice cream donut oat cake jelly-o pie sugar plum cheesecake. Bear claw dragée oat cake
                          dragée ice cream halvah tootsie roll. Danish cake oat cake pie macaroon tart donut gummies.
                          Jelly beans candy canes carrot cake. Fruitcake chocolate chupa chups.
                        </div>
                      </div>
                    </div>

                    <div class="accordion-item card active">
                      <h2 class="accordion-header text-body d-flex justify-content-between" id="accordionIconThree">
                        <button
                          type="button"
                          class="accordion-button"
                          data-bs-toggle="collapse"
                          data-bs-target="#accordionIcon-3"
                          aria-expanded="true"
                          aria-controls="accordionIcon-3">
                          Accordion Item 3
                        </button>
                      </h2>
                      <div
                        id="accordionIcon-3"
                        class="accordion-collapse collapse show"
                        data-bs-parent="#accordionIcon">
                        <div class="accordion-body">
                          Oat cake toffee chocolate bar jujubes. Marshmallow brownie lemon drops cheesecake. Bonbon
                          gingerbread marshmallow sweet jelly beans muffin. Sweet roll bear claw candy canes oat cake
                          dragée caramels. Ice cream wafer danish cookie caramels muffin.
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="card mb-4">
                <h5 class="card-header">Javascript behavior</h5>
                <div class="card-body">
                  <div class="row">
                    <!-- Custom content with heading -->
                    <div class="col-lg-6 mb-4 mb-xl-0">
                      <small class="text-light fw-medium">Vertical</small>
                      <div class="mt-3">
                        <div class="row">
                          <div class="col-md-4 col-12 mb-3 mb-md-0">
                            <div class="list-group">
                              <a
                                class="list-group-item list-group-item-action active"
                                id="list-home-list"
                                data-bs-toggle="list"
                                href="#list-home"
                                >Home</a
                              >
                              <a
                                class="list-group-item list-group-item-action"
                                id="list-profile-list"
                                data-bs-toggle="list"
                                href="#list-profile"
                                >Profile</a
                              >
                              <a
                                class="list-group-item list-group-item-action"
                                id="list-messages-list"
                                data-bs-toggle="list"
                                href="#list-messages"
                                >Messages</a
                              >
                              <a
                                class="list-group-item list-group-item-action"
                                id="list-settings-list"
                                data-bs-toggle="list"
                                href="#list-settings"
                                >Settings</a
                              >
                            </div>
                          </div>
                          <div class="col-md-8 col-12">
                            <div class="tab-content p-0">
                              <div class="tab-pane fade show active" id="list-home">
                                Donut sugar plum sweet roll biscuit. Cake oat cake gummi bears. Tart wafer wafer halvah
                                gummi bears cheesecake. Topping croissant cake sweet roll. Dessert fruitcake gingerbread
                                halvah marshmallow pudding bear claw cheesecake. Bonbon dragée cookie gummies. Pudding
                                marzipan liquorice. Sugar plum dragée cupcake cupcake cake dessert chocolate bar. Pastry
                                lollipop lemon drops lollipop halvah croissant. Pastry sweet gingerbread lemon drops
                                topping ice cream.
                              </div>
                              <div class="tab-pane fade" id="list-profile">
                                Muffin lemon drops chocolate chupa chups jelly beans dessert jelly-o. Soufflé gummies
                                gummies. Ice cream powder marshmallow cotton candy oat cake wafer. Marshmallow
                                gingerbread tootsie roll. Chocolate cake bonbon jelly beans lollipop jelly beans halvah
                                marzipan danish pie. Oat cake chocolate cake pudding bear claw liquorice gingerbread
                                icing sugar plum brownie. Toffee cookie apple pie cheesecake bear claw sugar plum wafer
                                gummi bears fruitcake.
                              </div>
                              <div class="tab-pane fade" id="list-messages">
                                Ice cream dessert candy sugar plum croissant cupcake tart pie apple pie. Pastry
                                chocolate chupa chups tiramisu. Tiramisu cookie oat cake. Pudding brownie bonbon. Pie
                                carrot cake chocolate macaroon. Halvah jelly jelly beans cake macaroon jelly-o. Danish
                                pastry dessert gingerbread powder halvah. Muffin bonbon fruitcake dragée sweet sesame
                                snaps oat cake marshmallow cheesecake. Cupcake donut sweet bonbon cheesecake soufflé
                                chocolate bar.
                              </div>
                              <div class="tab-pane fade" id="list-settings">
                                Marzipan cake oat cake. Marshmallow pie chocolate. Liquorice oat cake donut halvah
                                jelly-o. Jelly-o muffin macaroon cake gingerbread candy cupcake. Cake lollipop lollipop
                                jelly brownie cake topping chocolate. Pie oat cake jelly. Lemon drops halvah jelly
                                cookie bonbon cake cupcake ice cream. Donut tart bonbon sweet roll soufflé gummies
                                biscuit. Wafer toffee topping jelly beans icing pie apple pie toffee pudding. Tiramisu
                                powder macaroon tiramisu cake halvah.
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <small class="text-light fw-medium">Horizontal</small>
                      <div class="demo-inline-spacing mt-3">
                        <div class="list-group list-group-horizontal-md text-md-center">
                          <a
                            class="list-group-item list-group-item-action active"
                            id="home-list-item"
                            data-bs-toggle="list"
                            href="#horizontal-home"
                            >Home</a
                          >
                          <a
                            class="list-group-item list-group-item-action"
                            id="profile-list-item"
                            data-bs-toggle="list"
                            href="#horizontal-profile"
                            >Profile</a
                          >
                          <a
                            class="list-group-item list-group-item-action"
                            id="messages-list-item"
                            data-bs-toggle="list"
                            href="#horizontal-messages"
                            >Messages</a
                          >
                          <a
                            class="list-group-item list-group-item-action"
                            id="settings-list-item"
                            data-bs-toggle="list"
                            href="#horizontal-settings"
                            >Settings</a
                          >
                        </div>
                        <div class="tab-content px-0 mt-0">
                          <div class="tab-pane fade show active" id="horizontal-home">
                            Donut sugar plum sweet roll biscuit. Cake oat cake gummi bears. Tart wafer wafer halvah
                            gummi bears cheesecake. Topping croissant cake sweet roll. Dessert fruitcake gingerbread
                            halvah marshmallow pudding bear claw cheesecake. Bonbon dragée cookie gummies. Pudding
                            marzipan liquorice. Sugar plum dragée cupcake cupcake cake dessert chocolate bar. Pastry
                            lollipop lemon drops lollipop halvah croissant. Pastry sweet gingerbread lemon drops topping
                            ice cream.
                          </div>
                          <div class="tab-pane fade" id="horizontal-profile">
                            Muffin lemon drops chocolate chupa chups jelly beans dessert jelly-o. Soufflé gummies
                            gummies. Ice cream powder marshmallow cotton candy oat cake wafer. Marshmallow gingerbread
                            tootsie roll. Chocolate cake bonbon jelly beans lollipop jelly beans halvah marzipan danish
                            pie. Oat cake chocolate cake pudding bear claw liquorice gingerbread icing sugar plum
                            brownie. Toffee cookie apple pie cheesecake bear claw sugar plum wafer gummi bears
                            fruitcake.
                          </div>
                          <div class="tab-pane fade" id="horizontal-messages">
                            Ice cream dessert candy sugar plum croissant cupcake tart pie apple pie. Pastry chocolate
                            chupa chups tiramisu. Tiramisu cookie oat cake. Pudding brownie bonbon. Pie carrot cake
                            chocolate macaroon. Halvah jelly jelly beans cake macaroon jelly-o. Danish pastry dessert
                            gingerbread powder halvah. Muffin bonbon fruitcake dragée sweet sesame snaps oat cake
                            marshmallow cheesecake. Cupcake donut sweet bonbon cheesecake soufflé chocolate bar.
                          </div>
                          <div class="tab-pane fade" id="horizontal-settings">
                            Marzipan cake oat cake. Marshmallow pie chocolate. Liquorice oat cake donut halvah jelly-o.
                            Jelly-o muffin macaroon cake gingerbread candy cupcake. Cake lollipop lollipop jelly brownie
                            cake topping chocolate. Pie oat cake jelly. Lemon drops halvah jelly cookie bonbon cake
                            cupcake ice cream. Donut tart bonbon sweet roll soufflé gummies biscuit. Wafer toffee
                            topping jelly beans icing pie apple pie toffee pudding. Tiramisu powder macaroon tiramisu
                            cake halvah.
                          </div>
                        </div>
                      </div>
                    </div>
                    <!--/ Custom content with heading -->
                  </div>
                </div>
              </div>

               <!-- Tabs -->
              <h5 class="py-3 my-4">Tabs</h5>

              <div class="row">
                <div class="col-xl-6">
                  <h6 class="text-muted">Basic</h6>
                  <div class="nav-align-top nav-tabs-shadow mb-4">
                    <ul class="nav nav-tabs" role="tablist">
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link active"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-top-home"
                          aria-controls="navs-top-home"
                          aria-selected="true">
                          Home
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-top-profile"
                          aria-controls="navs-top-profile"
                          aria-selected="false">
                          Profile
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-top-messages"
                          aria-controls="navs-top-messages"
                          aria-selected="false">
                          Messages
                        </button>
                      </li>
                    </ul>
                    <div class="tab-content">
                      <div class="tab-pane fade show active" id="navs-top-home" role="tabpanel">
                        <p>
                          Icing pastry pudding oat cake. Lemon drops cotton candy caramels cake caramels sesame snaps
                          powder. Bear claw candy topping.
                        </p>
                        <p class="mb-0">
                          Tootsie roll fruitcake cookie. Dessert topping pie. Jujubes wafer carrot cake jelly. Bonbon
                          jelly-o jelly-o ice cream jelly beans candy canes cake bonbon. Cookie jelly beans marshmallow
                          jujubes sweet.
                        </p>
                      </div>
                      <div class="tab-pane fade" id="navs-top-profile" role="tabpanel">
                        <p>
                          Donut dragée jelly pie halvah. Danish gingerbread bonbon cookie wafer candy oat cake ice
                          cream. Gummies halvah tootsie roll muffin biscuit icing dessert gingerbread. Pastry ice cream
                          cheesecake fruitcake.
                        </p>
                        <p class="mb-0">
                          Jelly-o jelly beans icing pastry cake cake lemon drops. Muffin muffin pie tiramisu halvah
                          cotton candy liquorice caramels.
                        </p>
                      </div>
                      <div class="tab-pane fade" id="navs-top-messages" role="tabpanel">
                        <p>
                          Oat cake chupa chups dragée donut toffee. Sweet cotton candy jelly beans macaroon gummies
                          cupcake gummi bears cake chocolate.
                        </p>
                        <p class="mb-0">
                          Cake chocolate bar cotton candy apple pie tootsie roll ice cream apple pie brownie cake. Sweet
                          roll icing sesame snaps caramels danish toffee. Brownie biscuit dessert dessert. Pudding jelly
                          jelly-o tart brownie jelly.
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-6">
                  <h6 class="text-muted">Filled Tabs</h6>
                  <div class="nav-align-top nav-tabs-shadow mb-4">
                    <ul class="nav nav-tabs nav-fill" role="tablist">
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link active"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-justified-home"
                          aria-controls="navs-justified-home"
                          aria-selected="true">
                          <i class="tf-icons ti ti-home ti-xs me-1"></i> Home
                          <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger ms-1">3</span>
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-justified-profile"
                          aria-controls="navs-justified-profile"
                          aria-selected="false">
                          <i class="tf-icons ti ti-user ti-xs me-1"></i> Profile
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-justified-messages"
                          aria-controls="navs-justified-messages"
                          aria-selected="false">
                          <i class="tf-icons ti ti-message-dots ti-xs me-1"></i> Messages
                        </button>
                      </li>
                    </ul>
                    <div class="tab-content">
                      <div class="tab-pane fade show active" id="navs-justified-home" role="tabpanel">
                        <p>
                          Icing pastry pudding oat cake. Lemon drops cotton candy caramels cake caramels sesame snaps
                          powder. Bear claw candy topping.
                        </p>
                        <p class="mb-0">
                          Tootsie roll fruitcake cookie. Dessert topping pie. Jujubes wafer carrot cake jelly. Bonbon
                          jelly-o jelly-o ice cream jelly beans candy canes cake bonbon. Cookie jelly beans marshmallow
                          jujubes sweet.
                        </p>
                      </div>
                      <div class="tab-pane fade" id="navs-justified-profile" role="tabpanel">
                        <p>
                          Donut dragée jelly pie halvah. Danish gingerbread bonbon cookie wafer candy oat cake ice
                          cream. Gummies halvah tootsie roll muffin biscuit icing dessert gingerbread. Pastry ice cream
                          cheesecake fruitcake.
                        </p>
                        <p class="mb-0">
                          Jelly-o jelly beans icing pastry cake cake lemon drops. Muffin muffin pie tiramisu halvah
                          cotton candy liquorice caramels.
                        </p>
                      </div>
                      <div class="tab-pane fade" id="navs-justified-messages" role="tabpanel">
                        <p>
                          Oat cake chupa chups dragée donut toffee. Sweet cotton candy jelly beans macaroon gummies
                          cupcake gummi bears cake chocolate.
                        </p>
                        <p class="mb-0">
                          Cake chocolate bar cotton candy apple pie tootsie roll ice cream apple pie brownie cake. Sweet
                          roll icing sesame snaps caramels danish toffee. Brownie biscuit dessert dessert. Pudding jelly
                          jelly-o tart brownie jelly.
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-6">
                  <h6 class="text-muted">Vertical</h6>
                  <div class="nav-align-left nav-tabs-shadow mb-4">
                    <ul class="nav nav-tabs" role="tablist">
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link active"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-left-home"
                          aria-controls="navs-left-home"
                          aria-selected="true">
                          Home
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-left-profile"
                          aria-controls="navs-left-profile"
                          aria-selected="false">
                          Profile
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-left-messages"
                          aria-controls="navs-left-messages"
                          aria-selected="false">
                          Messages
                        </button>
                      </li>
                    </ul>
                    <div class="tab-content">
                      <div class="tab-pane fade show active" id="navs-left-home">
                        <p>
                          Icing pastry pudding oat cake. Lemon drops cotton candy caramels cake caramels sesame snaps
                          powder. Bear claw candy topping.
                        </p>
                        <p class="mb-0">
                          Tootsie roll fruitcake cookie. Dessert topping pie. Jujubes wafer carrot cake jelly. Bonbon
                          jelly-o jelly-o ice cream jelly beans candy canes cake bonbon. Cookie jelly beans marshmallow
                          jujubes sweet.
                        </p>
                      </div>
                      <div class="tab-pane fade" id="navs-left-profile">
                        <p>
                          Donut dragée jelly pie halvah. Danish gingerbread bonbon cookie wafer candy oat cake ice
                          cream. Gummies halvah tootsie roll muffin biscuit icing dessert gingerbread. Pastry ice cream
                          cheesecake fruitcake.
                        </p>
                        <p class="mb-0">
                          Jelly-o jelly beans icing pastry cake cake lemon drops. Muffin muffin pie tiramisu halvah
                          cotton candy liquorice caramels.
                        </p>
                      </div>
                      <div class="tab-pane fade" id="navs-left-messages">
                        <p>
                          Oat cake chupa chups dragée donut toffee. Sweet cotton candy jelly beans macaroon gummies
                          cupcake gummi bears cake chocolate.
                        </p>
                        <p class="mb-0">
                          Cake chocolate bar cotton candy apple pie tootsie roll ice cream apple pie brownie cake. Sweet
                          roll icing sesame snaps caramels danish toffee. Brownie biscuit dessert dessert. Pudding jelly
                          jelly-o tart brownie jelly.
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-6">
                  <h6 class="text-muted">Within cards</h6>
                  <div class="card text-center mb-3">
                    <div class="card-header pt-0">
                      <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                          <button
                            type="button"
                            class="nav-link active"
                            role="tab"
                            data-bs-toggle="tab"
                            data-bs-target="#navs-within-card-active"
                            aria-controls="navs-within-card-active"
                            aria-selected="true">
                            Active
                          </button>
                        </li>
                        <li class="nav-item">
                          <button
                            type="button"
                            class="nav-link"
                            role="tab"
                            data-bs-toggle="tab"
                            data-bs-target="#navs-within-card-link"
                            aria-controls="navs-within-card-link"
                            aria-selected="false">
                            Link
                          </button>
                        </li>
                        <li class="nav-item">
                          <button
                            type="button"
                            class="nav-link disabled"
                            data-bs-toggle="tab"
                            role="tab"
                            aria-selected="false">
                            Disabled
                          </button>
                        </li>
                      </ul>
                    </div>
                    <div class="card-body">
                      <div class="tab-content p-0 pt-4">
                        <div class="tab-pane fade show active" id="navs-within-card-active" role="tabpanel">
                          <h4 class="card-title">Special active title</h4>
                          <p class="card-text">
                            With supporting text below as a natural lead-in to additional content.
                          </p>
                          <a href="javascript:void(0)" class="btn btn-primary">Go somewhere</a>
                        </div>
                        <div class="tab-pane fade" id="navs-within-card-link" role="tabpanel">
                          <h4 class="card-title">Special link title</h4>
                          <p class="card-text">
                            With supporting text below as a natural lead-in to additional content.
                          </p>
                          <a href="javascript:void(0)" class="btn btn-secondary">Go somewhere</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Tabs -->

              <hr class="container-m-nx mt-5" />

              <!-- Pills -->
              <h5 class="py-3 my-4">Pills</h5>

              <div class="row">
                <div class="col-xl-6">
                  <h6 class="text-muted">Basic</h6>
                  <div class="nav-align-top mb-4">
                    <ul class="nav nav-pills mb-3" role="tablist">
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link active"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-top-home"
                          aria-controls="navs-pills-top-home"
                          aria-selected="true">
                          Home
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-top-profile"
                          aria-controls="navs-pills-top-profile"
                          aria-selected="false">
                          Profile
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-top-messages"
                          aria-controls="navs-pills-top-messages"
                          aria-selected="false">
                          Messages
                        </button>
                      </li>
                    </ul>
                    <div class="tab-content">
                      <div class="tab-pane fade show active" id="navs-pills-top-home" role="tabpanel">
                        <p>
                          Icing pastry pudding oat cake. Lemon drops cotton candy caramels cake caramels sesame snaps
                          powder. Bear claw candy topping.
                        </p>
                        <p class="mb-0">
                          Tootsie roll fruitcake cookie. Dessert topping pie. Jujubes wafer carrot cake jelly. Bonbon
                          jelly-o jelly-o ice cream jelly beans candy canes cake bonbon. Cookie jelly beans marshmallow
                          jujubes sweet.
                        </p>
                      </div>
                      <div class="tab-pane fade" id="navs-pills-top-profile" role="tabpanel">
                        <p>
                          Donut dragée jelly pie halvah. Danish gingerbread bonbon cookie wafer candy oat cake ice
                          cream. Gummies halvah tootsie roll muffin biscuit icing dessert gingerbread. Pastry ice cream
                          cheesecake fruitcake.
                        </p>
                        <p class="mb-0">
                          Jelly-o jelly beans icing pastry cake cake lemon drops. Muffin muffin pie tiramisu halvah
                          cotton candy liquorice caramels.
                        </p>
                      </div>
                      <div class="tab-pane fade" id="navs-pills-top-messages" role="tabpanel">
                        <p>
                          Oat cake chupa chups dragée donut toffee. Sweet cotton candy jelly beans macaroon gummies
                          cupcake gummi bears cake chocolate.
                        </p>
                        <p class="mb-0">
                          Cake chocolate bar cotton candy apple pie tootsie roll ice cream apple pie brownie cake. Sweet
                          roll icing sesame snaps caramels danish toffee. Brownie biscuit dessert dessert. Pudding jelly
                          jelly-o tart brownie jelly.
                        </p>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-xl-6">
                  <h6 class="text-muted">Filled Pills</h6>
                  <div class="nav-align-top mb-4">
                    <ul class="nav nav-pills mb-3 nav-fill" role="tablist">
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link active"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-justified-home"
                          aria-controls="navs-pills-justified-home"
                          aria-selected="true">
                          <i class="tf-icons ti ti-home ti-xs me-1"></i> Home
                          <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-danger ms-1">3</span>
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-justified-profile"
                          aria-controls="navs-pills-justified-profile"
                          aria-selected="false">
                          <i class="tf-icons ti ti-user ti-xs me-1"></i> Profile
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-justified-messages"
                          aria-controls="navs-pills-justified-messages"
                          aria-selected="false">
                          <i class="tf-icons ti ti-message-dots ti-xs me-1"></i> Messages
                        </button>
                      </li>
                    </ul>
                    <div class="tab-content">
                      <div class="tab-pane fade show active" id="navs-pills-justified-home" role="tabpanel">
                        <p>
                          Icing pastry pudding oat cake. Lemon drops cotton candy caramels cake caramels sesame snaps
                          powder. Bear claw candy topping.
                        </p>
                        <p class="mb-0">
                          Tootsie roll fruitcake cookie. Dessert topping pie. Jujubes wafer carrot cake jelly. Bonbon
                          jelly-o jelly-o ice cream jelly beans candy canes cake bonbon. Cookie jelly beans marshmallow
                          jujubes sweet.
                        </p>
                      </div>
                      <div class="tab-pane fade" id="navs-pills-justified-profile" role="tabpanel">
                        <p>
                          Donut dragée jelly pie halvah. Danish gingerbread bonbon cookie wafer candy oat cake ice
                          cream. Gummies halvah tootsie roll muffin biscuit icing dessert gingerbread. Pastry ice cream
                          cheesecake fruitcake.
                        </p>
                        <p class="mb-0">
                          Jelly-o jelly beans icing pastry cake cake lemon drops. Muffin muffin pie tiramisu halvah
                          cotton candy liquorice caramels.
                        </p>
                      </div>
                      <div class="tab-pane fade" id="navs-pills-justified-messages" role="tabpanel">
                        <p>
                          Oat cake chupa chups dragée donut toffee. Sweet cotton candy jelly beans macaroon gummies
                          cupcake gummi bears cake chocolate.
                        </p>
                        <p class="mb-0">
                          Cake chocolate bar cotton candy apple pie tootsie roll ice cream apple pie brownie cake. Sweet
                          roll icing sesame snaps caramels danish toffee. Brownie biscuit dessert dessert. Pudding jelly
                          jelly-o tart brownie jelly.
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-6">
                  <h6 class="text-muted">Vertical</h6>
                  <div class="nav-align-left mb-4">
                    <ul class="nav nav-pills me-3" role="tablist">
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link active"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-left-home"
                          aria-controls="navs-pills-left-home"
                          aria-selected="true">
                          Home
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-left-profile"
                          aria-controls="navs-pills-left-profile"
                          aria-selected="false">
                          Profile
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-left-messages"
                          aria-controls="navs-pills-left-messages"
                          aria-selected="false">
                          Messages
                        </button>
                      </li>
                    </ul>
                    <div class="tab-content">
                      <div class="tab-pane fade show active" id="navs-pills-left-home" role="tabpanel">
                        <p>
                          Icing pastry pudding oat cake. Lemon drops cotton candy caramels cake caramels sesame snaps
                          powder. Bear claw candy topping.
                        </p>
                        <p class="mb-0">
                          Tootsie roll fruitcake cookie. Dessert topping pie. Jujubes wafer carrot cake jelly. Bonbon
                          jelly-o jelly-o ice cream jelly beans candy canes cake bonbon. Cookie jelly beans marshmallow
                          jujubes sweet.
                        </p>
                      </div>
                      <div class="tab-pane fade" id="navs-pills-left-profile" role="tabpanel">
                        <p>
                          Donut dragée jelly pie halvah. Danish gingerbread bonbon cookie wafer candy oat cake ice
                          cream. Gummies halvah tootsie roll muffin biscuit icing dessert gingerbread. Pastry ice cream
                          cheesecake fruitcake.
                        </p>
                        <p class="mb-0">
                          Jelly-o jelly beans icing pastry cake cake lemon drops. Muffin muffin pie tiramisu halvah
                          cotton candy liquorice caramels.
                        </p>
                      </div>
                      <div class="tab-pane fade" id="navs-pills-left-messages" role="tabpanel">
                        <p>
                          Oat cake chupa chups dragée donut toffee. Sweet cotton candy jelly beans macaroon gummies
                          cupcake gummi bears cake chocolate.
                        </p>
                        <p class="mb-0">
                          Cake chocolate bar cotton candy apple pie tootsie roll ice cream apple pie brownie cake. Sweet
                          roll icing sesame snaps caramels danish toffee. Brownie biscuit dessert dessert. Pudding jelly
                          jelly-o tart brownie jelly.
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-6">
                  <h6 class="text-muted">Within cards</h6>
                  <div class="card text-center mb-3">
                    <div class="card-header">
                      <ul class="nav nav-pills card-header-pills" role="tablist">
                        <li class="nav-item">
                          <button
                            type="button"
                            class="nav-link active"
                            role="tab"
                            data-bs-toggle="tab"
                            data-bs-target="#navs-pills-within-card-active"
                            aria-controls="navs-pills-within-card-active"
                            aria-selected="true">
                            Active
                          </button>
                        </li>
                        <li class="nav-item">
                          <button
                            type="button"
                            class="nav-link"
                            role="tab"
                            data-bs-toggle="tab"
                            data-bs-target="#navs-pills-within-card-link"
                            aria-controls="navs-pills-within-card-link"
                            aria-selected="false">
                            Link
                          </button>
                        </li>
                        <li class="nav-item">
                          <button
                            type="button"
                            class="nav-link disabled"
                            role="tab"
                            data-bs-toggle="tab"
                            aria-selected="false">
                            Disabled
                          </button>
                        </li>
                      </ul>
                    </div>
                    <div class="card-body">
                      <div class="tab-content p-0">
                        <div class="tab-pane fade show active" id="navs-pills-within-card-active" role="tabpanel">
                          <h4 class="card-title">Special active title</h4>
                          <p class="card-text">
                            With supporting text below as a natural lead-in to additional content.
                          </p>
                          <a href="javascript:void(0)" class="btn btn-primary">Go somewhere</a>
                        </div>
                        <div class="tab-pane fade" id="navs-pills-within-card-link" role="tabpanel">
                          <h4 class="card-title">Special link title</h4>
                          <p class="card-text">
                            With supporting text below as a natural lead-in to additional content.
                          </p>
                          <a href="javascript:void(0)" class="btn btn-secondary">Go somewhere</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

               <!-- Block UI -->
              <div class="row">
                <!-- Block Ui Section-->
                <div class="col-xl-6 col-12">
                  <div class="card mb-4">
                    <h5 class="card-header">Basic Examples</h5>
                    <div class="card-body">
                      <div class="border p-3" id="section-block">
                        <p>
                          Lorem ipsum dolor sit amet, an vel affert soleat possim. Usu meis neglegentur ut, oporteat
                          salutandi dignissim at mea. Pericula erroribus quaerendum ex duo, his autem accusamus ad,
                          alienum detracto rationibus vis et. No est volumus ocurreret vituperata.
                        </p>
                      </div>
                      <div class="demo-inline-spacing">
                        <button class="btn btn-primary btn-section-block">Default</button>
                        <button class="btn btn-primary btn-section-block-overlay">Overlay Color</button>
                        <button class="btn btn-primary btn-section-block-spinner">Custom Spinner</button>
                        <button class="btn btn-primary btn-section-block-custom">Custom Message</button>
                        <button class="btn btn-primary btn-section-block-multiple">Multiple Message</button>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /Block Ui Section-->
                <!-- Block Ui Card-->
                <div class="col-xl-6 col-12">
                  <div class="card mb-4" id="card-block">
                    <h5 class="card-header">Card Blocking</h5>
                    <div class="card-body">
                      <p class="card-text">
                        Lorem ipsum dolor sit amet, an vel affert soleat possim. Usu meis neglegentur ut, oporteat
                        salutandi dignissim at mea. Pericula erroribus quaerendum ex duo, his autem accusamus ad,
                        alienum detracto rationibus vis et. No est volumus ocurreret vituperata.
                      </p>
                      <p class="card-text">
                        Lorem ipsum dolor sit amet, an vel affert soleat possim. Usu meis neglegentur ut, oporteat
                        salutandi dignissim
                      </p>
                      <div class="block-ui-btn demo-inline-spacing">
                        <button class="btn btn-primary btn-card-block">Default</button>
                        <button class="btn btn-primary btn-card-block-overlay">Overlay Color</button>
                        <button class="btn btn-primary btn-card-block-spinner">Custom Spinner</button>
                        <button class="btn btn-primary btn-card-block-custom">Custom Message</button>
                        <button class="btn btn-primary btn-card-block-multiple">Multiple Message</button>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Block Ui Card-->
                <!-- /Block Ui Page-->
                <div class="col-xl-6 col-12">
                  <div class="card mb-4" id="page-block">
                    <h5 class="card-header">Page Blocking</h5>
                    <div class="card-body">
                      <p class="card-text">
                        Lorem ipsum dolor sit amet, an vel affert soleat possim. Usu meis neglegentur ut, oporteat
                        salutandi dignissim at mea. Pericula erroribus quaerendum ex duo, his autem accusamus ad,
                        alienum detracto rationibus vis et. No est volumus ocurreret vituperata.
                      </p>
                      <p class="card-text">
                        Lorem ipsum dolor sit amet, an vel affert soleat possim. Usu meis neglegentur ut, oporteat
                        salutandi dignissim
                      </p>
                      <div class="block-ui-btn demo-inline-spacing">
                        <button class="btn btn-primary btn-page-block">Default</button>
                        <button class="btn btn-primary btn-page-block-overlay">Overlay Color</button>
                        <button class="btn btn-primary btn-page-block-spinner">Custom Spinner</button>
                        <button class="btn btn-primary btn-page-block-custom">Custom Message</button>
                        <button class="btn btn-primary btn-page-block-multiple">Multiple Message</button>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Block Ui Page-->
                <!-- /Block Ui Form-->
                <div class="col-xl-6 col-12">
                  <div class="card">
                    <h5 class="card-header">Form Block</h5>
                    <div class="card-body">
                      <div class="p-2 form-block">
                        <div class="mb-3">
                          <label class="form-label" for="username">Username</label>
                          <input class="form-control" type="text" id="username" placeholder="username" />
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="email">Email</label>
                          <input class="form-control" type="email" id="email" placeholder="Email" />
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="password">Password</label>
                          <input class="form-control" type="password" id="password" placeholder="Password" />
                        </div>
                        <div class="mb-3 text-end">
                          <button class="btn btn-primary disabled me-sm-3 me-1">Submit</button>
                          <button class="btn btn-label-secondary disabled">Reset</button>
                        </div>
                      </div>
                      <div class="block-ui-btn demo-inline-spacing">
                        <button class="btn btn-primary btn-form-block">Default</button>
                        <button class="btn btn-primary btn-form-block-overlay">Overlay Color</button>
                        <button class="btn btn-primary btn-form-block-spinner">Custom Spinner</button>
                        <button class="btn btn-primary btn-form-block-custom">Custom Message</button>
                        <button class="btn btn-primary btn-form-block-multiple">Multiple Message</button>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /Block Ui Forms-->
              </div>
              <!-- /Block UI -->

              
      </div>

      <div class="row">
        <div class="col-12">
          <div class="card tour-card">
            <h5 class="card-header">Tour</h5>
            <div class="card-body">
              <button class="btn btn-primary" id="shepherd-example">Start tour</button>
            </div>
          </div>
        </div>
      </div>

      <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="py-3 mb-4"><span class="text-muted fw-light">Forms /</span> Input groups</h4>

              <div class="row">
                <!-- Basic -->
                <div class="col-md-6">
                  <div class="card mb-4">
                    <h5 class="card-header">Basic</h5>
                    <div class="card-body demo-vertical-spacing demo-only-element">
                      <div class="input-group">
                        <span class="input-group-text" id="basic-addon11">@</span>
                        <input
                          type="text"
                          class="form-control"
                          placeholder="Username"
                          aria-label="Username"
                          aria-describedby="basic-addon11" />
                      </div>

                      <div class="form-password-toggle">
                        <label class="form-label" for="basic-default-password12">Password</label>
                        <div class="input-group">
                          <input
                            type="password"
                            class="form-control"
                            id="basic-default-password12"
                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                            aria-describedby="basic-default-password2" />
                          <span id="basic-default-password2" class="input-group-text cursor-pointer"
                            ><i class="ti ti-eye-off"></i
                          ></span>
                        </div>
                      </div>

                      <div class="input-group">
                        <input
                          type="text"
                          class="form-control"
                          placeholder="Recipient's username"
                          aria-label="Recipient's username"
                          aria-describedby="basic-addon13" />
                        <span class="input-group-text" id="basic-addon13">@example.com</span>
                      </div>

                      <div class="input-group">
                        <span class="input-group-text" id="basic-addon14">https://example.com/users/</span>
                        <input
                          type="text"
                          class="form-control"
                          placeholder="URL"
                          id="basic-url1"
                          aria-describedby="basic-addon14" />
                      </div>

                      <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input
                          type="number"
                          class="form-control"
                          placeholder="Amount"
                          aria-label="Amount (to the nearest dollar)" />
                        <span class="input-group-text">.00</span>
                      </div>

                      <div class="input-group">
                        <span class="input-group-text">With textarea</span>
                        <textarea class="form-control" aria-label="With textarea" placeholder="Comment"></textarea>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Merged -->
                <div class="col-md-6">
                  <div class="card mb-4">
                    <h5 class="card-header">Merged</h5>
                    <div class="card-body demo-vertical-spacing demo-only-element">
                      <div class="input-group input-group-merge">
                        <span class="input-group-text" id="basic-addon-search31"><i class="ti ti-search"></i></span>
                        <input
                          type="text"
                          class="form-control"
                          placeholder="Search..."
                          aria-label="Search..."
                          aria-describedby="basic-addon-search31" />
                      </div>

                      <div class="form-password-toggle">
                        <label class="form-label" for="basic-default-password32">Password</label>
                        <div class="input-group input-group-merge">
                          <input
                            type="password"
                            class="form-control"
                            id="basic-default-password32"
                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                            aria-describedby="basic-default-password" />
                          <span class="input-group-text cursor-pointer" id="basic-default-password"
                            ><i class="ti ti-eye-off"></i
                          ></span>
                        </div>
                      </div>

                      <div class="input-group input-group-merge">
                        <input
                          type="text"
                          class="form-control"
                          placeholder="Recipient's username"
                          aria-label="Recipient's username"
                          aria-describedby="basic-addon33" />
                        <span class="input-group-text" id="basic-addon33">@example.com</span>
                      </div>

                      <div class="input-group input-group-merge">
                        <span class="input-group-text" id="basic-addon34">https://example.com/users/</span>
                        <input type="text" class="form-control" id="basic-url3" aria-describedby="basic-addon34" />
                      </div>

                      <div class="input-group input-group-merge">
                        <span class="input-group-text">$</span>
                        <input
                          type="number"
                          class="form-control"
                          placeholder="100"
                          aria-label="Amount (to the nearest dollar)" />
                        <span class="input-group-text">.00</span>
                      </div>

                      <div class="input-group input-group-merge">
                        <span class="input-group-text">With textarea</span>
                        <textarea class="form-control" aria-label="With textarea"></textarea>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Sizing -->
                <div class="col-md-6">
                  <div class="card mb-4">
                    <h5 class="card-header">Sizing & Shape</h5>
                    <div class="card-body demo-vertical-spacing demo-only-element">
                      <div class="input-group input-group-lg">
                        <span class="input-group-text">@</span>
                        <input type="text" class="form-control" placeholder="Username" />
                      </div>

                      <div class="input-group">
                        <span class="input-group-text">@</span>
                        <input type="text" class="form-control" placeholder="Username" />
                      </div>

                      <div class="input-group input-group-sm">
                        <span class="input-group-text">@</span>
                        <input type="text" class="form-control" placeholder="Username" />
                      </div>
                    </div>
                    <hr class="m-0" />
                    <div class="card-body">
                      <div class="input-group rounded-pill">
                        <span class="input-group-text">@</span>
                        <input type="text" class="form-control" placeholder="Username" />
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Checkbox and radio addons -->
                <div class="col-md-6">
                  <div class="card mb-4">
                    <h5 class="card-header">Checkbox and radio addons</h5>
                    <div class="card-body demo-vertical-spacing demo-only-element">
                      <div class="input-group">
                        <div class="input-group-text">
                          <input
                            class="form-check-input mt-0"
                            type="checkbox"
                            value=""
                            aria-label="Checkbox for following text input" />
                        </div>
                        <input type="text" class="form-control" aria-label="Text input with checkbox" />
                      </div>

                      <div class="input-group">
                        <div class="input-group-text">
                          <input
                            class="form-check-input mt-0"
                            type="radio"
                            value=""
                            aria-label="Radio button for following text input" />
                        </div>
                        <input type="text" class="form-control" aria-label="Text input with radio button" />
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row">
                <!-- Multiple inputs & addon -->
                <div class="col-md-6">
                  <div class="card mb-4">
                    <h5 class="card-header">Multiple inputs & addon</h5>

                    <div class="card-body demo-vertical-spacing demo-only-element">
                      <small class="text-light fw-medium d-block">Multiple inputs</small>
                      <div class="input-group">
                        <span class="input-group-text">First and last name</span>
                        <input type="text" aria-label="First name" class="form-control" />
                        <input type="text" aria-label="Last name" class="form-control" />
                      </div>

                      <small class="text-light fw-medium d-block pt-3">Multiple addons</small>
                      <div class="input-group">
                        <span class="input-group-text">$</span>
                        <span class="input-group-text">0.00</span>
                        <input
                          type="number"
                          class="form-control"
                          aria-label="Dollar amount (with dot and two decimal places)" />
                      </div>

                      <div class="input-group">
                        <input
                          type="number"
                          class="form-control"
                          aria-label="Dollar amount (with dot and two decimal places)" />
                        <span class="input-group-text">$</span>
                        <span class="input-group-text">0.00</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Button with dropdowns & addons -->
              <div class="row">
                <div class="col-md-6">
                  <div class="card mb-4">
                    <h5 class="card-header">Button with dropdowns & addons</h5>
                    <div class="card-body demo-vertical-spacing demo-only-element">
                      <small class="text-light fw-medium d-block">Button addons</small>
                      <div class="input-group">
                        <button class="btn btn-outline-primary" type="button" id="button-addon1">Button</button>
                        <input
                          type="text"
                          class="form-control"
                          placeholder=""
                          aria-label="Example text with button addon"
                          aria-describedby="button-addon1" />
                      </div>

                      <div class="input-group">
                        <input
                          type="text"
                          class="form-control"
                          placeholder="Recipient's username"
                          aria-label="Recipient's username"
                          aria-describedby="button-addon2" />
                        <button class="btn btn-outline-primary" type="button" id="button-addon2">Button</button>
                      </div>

                      <div class="input-group">
                        <button class="btn btn-outline-primary" type="button">Button</button>
                        <button class="btn btn-outline-primary" type="button">Button</button>
                        <input
                          type="text"
                          class="form-control"
                          placeholder=""
                          aria-label="Example text with two button addons" />
                      </div>

                      <div class="input-group">
                        <input
                          type="text"
                          class="form-control"
                          placeholder="Recipient's username"
                          aria-label="Recipient's username with two button addons" />
                        <button class="btn btn-outline-primary" type="button">Button</button>
                        <button class="btn btn-outline-primary" type="button">Button</button>
                      </div>

                      <small class="text-light fw-medium d-block pt-3">Button with dropdowns</small>
                      <div class="input-group">
                        <button
                          class="btn btn-outline-primary dropdown-toggle"
                          type="button"
                          data-bs-toggle="dropdown"
                          aria-expanded="false">
                          Dropdown
                        </button>
                        <ul class="dropdown-menu">
                          <li><a class="dropdown-item" href="javascript:void(0);">Action</a></li>
                          <li><a class="dropdown-item" href="javascript:void(0);">Another action</a></li>
                          <li><a class="dropdown-item" href="javascript:void(0);">Something else here</a></li>
                          <li>
                            <hr class="dropdown-divider" />
                          </li>
                          <li><a class="dropdown-item" href="javascript:void(0);">Separated link</a></li>
                        </ul>
                        <input type="text" class="form-control" aria-label="Text input with dropdown button" />
                      </div>

                      <div class="input-group">
                        <input type="text" class="form-control" aria-label="Text input with dropdown button" />
                        <button
                          class="btn btn-outline-primary dropdown-toggle"
                          type="button"
                          data-bs-toggle="dropdown"
                          aria-expanded="false">
                          Dropdown
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                          <li><a class="dropdown-item" href="javascript:void(0);">Action</a></li>
                          <li><a class="dropdown-item" href="javascript:void(0);">Another action</a></li>
                          <li><a class="dropdown-item" href="javascript:void(0);">Something else here</a></li>
                          <li>
                            <hr class="dropdown-divider" />
                          </li>
                          <li><a class="dropdown-item" href="javascript:void(0);">Separated link</a></li>
                        </ul>
                      </div>

                      <div class="input-group">
                        <button
                          class="btn btn-outline-primary dropdown-toggle"
                          type="button"
                          data-bs-toggle="dropdown"
                          aria-expanded="false">
                          Dropdown
                        </button>
                        <ul class="dropdown-menu">
                          <li><a class="dropdown-item" href="javascript:void(0);">Action before</a></li>
                          <li><a class="dropdown-item" href="javascript:void(0);">Another action before</a></li>
                          <li><a class="dropdown-item" href="javascript:void(0);">Something else here</a></li>
                          <li>
                            <hr class="dropdown-divider" />
                          </li>
                          <li><a class="dropdown-item" href="javascript:void(0);">Separated link</a></li>
                        </ul>
                        <input type="text" class="form-control" aria-label="Text input with 2 dropdown buttons" />
                        <button
                          class="btn btn-outline-primary dropdown-toggle"
                          type="button"
                          data-bs-toggle="dropdown"
                          aria-expanded="false">
                          Dropdown
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                          <li><a class="dropdown-item" href="javascript:void(0);">Action</a></li>
                          <li><a class="dropdown-item" href="javascript:void(0);">Another action</a></li>
                          <li><a class="dropdown-item" href="javascript:void(0);">Something else here</a></li>
                          <li>
                            <hr class="dropdown-divider" />
                          </li>
                          <li><a class="dropdown-item" href="javascript:void(0);">Separated link</a></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <!-- Segmented buttons -->
                  <div class="row">
                    <div class="col-12">
                      <div class="card mb-4">
                        <h5 class="card-header">Segmented buttons</h5>
                        <div class="card-body demo-vertical-spacing demo-only-element">
                          <div class="input-group">
                            <button type="button" class="btn btn-outline-primary">Action</button>
                            <button
                              type="button"
                              class="btn btn-outline-primary dropdown-toggle dropdown-toggle-split"
                              data-bs-toggle="dropdown"
                              aria-expanded="false">
                              <span class="visually-hidden">Toggle Dropdown</span>
                            </button>
                            <ul class="dropdown-menu">
                              <li><a class="dropdown-item" href="javascript:void(0);">Action</a></li>
                              <li><a class="dropdown-item" href="javascript:void(0);">Another action</a></li>
                              <li><a class="dropdown-item" href="javascript:void(0);">Something else here</a></li>
                              <li>
                                <hr class="dropdown-divider" />
                              </li>
                              <li><a class="dropdown-item" href="javascript:void(0);">Separated link</a></li>
                            </ul>
                            <input
                              type="text"
                              class="form-control"
                              aria-label="Text input with segmented dropdown button" />
                          </div>

                          <div class="input-group">
                            <input
                              type="text"
                              class="form-control"
                              aria-label="Text input with segmented dropdown button" />
                            <button type="button" class="btn btn-outline-primary">Action</button>
                            <button
                              type="button"
                              class="btn btn-outline-primary dropdown-toggle dropdown-toggle-split"
                              data-bs-toggle="dropdown"
                              aria-expanded="false">
                              <span class="visually-hidden">Toggle Dropdown</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                              <li><a class="dropdown-item" href="javascript:void(0);">Action</a></li>
                              <li><a class="dropdown-item" href="javascript:void(0);">Another action</a></li>
                              <li><a class="dropdown-item" href="javascript:void(0);">Something else here</a></li>
                              <li>
                                <hr class="dropdown-divider" />
                              </li>
                              <li><a class="dropdown-item" href="javascript:void(0);">Separated link</a></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Custom select -->
                  <div class="row">
                    <div class="col-12">
                      <div class="card mb-4">
                        <h5 class="card-header">Custom select</h5>
                        <div class="card-body demo-vertical-spacing demo-only-element">
                          <div class="input-group">
                            <label class="input-group-text" for="inputGroupSelect01">Options</label>
                            <select class="form-select" id="inputGroupSelect01">
                              <option selected>Choose...</option>
                              <option value="1">One</option>
                              <option value="2">Two</option>
                              <option value="3">Three</option>
                            </select>
                          </div>

                          <div class="input-group">
                            <select class="form-select" id="inputGroupSelect02">
                              <option selected>Choose...</option>
                              <option value="1">One</option>
                              <option value="2">Two</option>
                              <option value="3">Three</option>
                            </select>
                            <label class="input-group-text" for="inputGroupSelect02">Options</label>
                          </div>

                          <div class="input-group">
                            <button class="btn btn-outline-primary" type="button">Button</button>
                            <select
                              class="form-select"
                              id="inputGroupSelect03"
                              aria-label="Example select with button addon">
                              <option selected>Choose...</option>
                              <option value="1">One</option>
                              <option value="2">Two</option>
                              <option value="3">Three</option>
                            </select>
                          </div>

                          <div class="input-group">
                            <select
                              class="form-select"
                              id="inputGroupSelect04"
                              aria-label="Example select with button addon">
                              <option selected>Choose...</option>
                              <option value="1">One</option>
                              <option value="2">Two</option>
                              <option value="3">Three</option>
                            </select>
                            <button class="btn btn-outline-primary" type="button">Button</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Custom file input -->
              <div class="row">
                <div class="col-12">
                  <div class="card">
                    <h5 class="card-header">Custom file input</h5>
                    <div class="card-body demo-vertical-spacing demo-only-element">
                      <div class="input-group">
                        <label class="input-group-text" for="inputGroupFile01">Upload</label>
                        <input type="file" class="form-control" id="inputGroupFile01" />
                      </div>

                      <div class="input-group">
                        <input type="file" class="form-control" id="inputGroupFile02" />
                        <label class="input-group-text" for="inputGroupFile02">Upload</label>
                      </div>

                      <div class="input-group">
                        <button class="btn btn-outline-primary" type="button" id="inputGroupFileAddon03">Button</button>
                        <input
                          type="file"
                          class="form-control"
                          id="inputGroupFile03"
                          aria-describedby="inputGroupFileAddon03"
                          aria-label="Upload" />
                      </div>

                      <div class="input-group">
                        <input
                          type="file"
                          class="form-control"
                          id="inputGroupFile04"
                          aria-describedby="inputGroupFileAddon04"
                          aria-label="Upload" />
                        <button class="btn btn-outline-primary" type="button" id="inputGroupFileAddon04">Button</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          <div class="row">
            <div class="col-xl-6">
                  <div class="card mb-4">
                    <h5 class="card-header">Checkboxes and Radios</h5>
                    <!-- Checkboxes and Radios -->
                    <div class="row row-bordered g-0">
                      <div class="col-md p-4">
                        <small class="text-light fw-medium">Checkboxes</small>
                        <div class="form-check mt-3">
                          <input class="form-check-input" type="checkbox" value="" id="defaultCheck1" />
                          <label class="form-check-label" for="defaultCheck1"> Unchecked </label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" value="" id="defaultCheck2" checked />
                          <label class="form-check-label" for="defaultCheck2"> Indeterminate </label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" value="" id="defaultCheck3" checked />
                          <label class="form-check-label" for="defaultCheck3"> Checked </label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" value="" id="disabledCheck1" disabled />
                          <label class="form-check-label" for="disabledCheck1"> Disabled Unchecked </label>
                        </div>
                        <div class="form-check">
                          <input
                            class="form-check-input"
                            type="checkbox"
                            value=""
                            id="disabledCheck2"
                            disabled
                            checked />
                          <label class="form-check-label" for="disabledCheck2"> Disabled Checked </label>
                        </div>
                      </div>
                      <div class="col-md p-4">
                        <small class="text-light fw-medium">Radio</small>
                        <div class="form-check mt-3">
                          <input
                            name="default-radio-1"
                            class="form-check-input"
                            type="radio"
                            value=""
                            id="defaultRadio1" />
                          <label class="form-check-label" for="defaultRadio1"> Unchecked </label>
                        </div>
                        <div class="form-check">
                          <input
                            name="default-radio-1"
                            class="form-check-input"
                            type="radio"
                            value=""
                            id="defaultRadio2"
                            checked />
                          <label class="form-check-label" for="defaultRadio2"> Checked </label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" value="" id="disabledRadio1" disabled />
                          <label class="form-check-label" for="disabledRadio1"> Disabled unchecked </label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" value="" id="disabledRadio2" disabled checked />
                          <label class="form-check-label" for="disabledRadio2"> Disabled checkbox </label>
                        </div>
                      </div>
                    </div>
                    <hr class="m-0" />
                    <!-- Inline Checkboxes -->
                    <div class="row row-bordered g-0">
                      <div class="col-md p-4">
                        <small class="text-light fw-medium d-block">Inline Checkboxes</small>
                        <div class="form-check form-check-inline mt-3">
                          <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1" />
                          <label class="form-check-label" for="inlineCheckbox1">1</label>
                        </div>
                        <div class="form-check form-check-inline">
                          <input class="form-check-input" type="checkbox" id="inlineCheckbox2" value="option2" />
                          <label class="form-check-label" for="inlineCheckbox2">2</label>
                        </div>
                        <div class="form-check form-check-inline">
                          <input
                            class="form-check-input"
                            type="checkbox"
                            id="inlineCheckbox3"
                            value="option3"
                            disabled />
                          <label class="form-check-label" for="inlineCheckbox3">3 (disabled)</label>
                        </div>
                      </div>
                      <div class="col-md p-4">
                        <small class="text-light fw-medium d-block">Inline Radio</small>
                        <div class="form-check form-check-inline mt-3">
                          <input
                            class="form-check-input"
                            type="radio"
                            name="inlineRadioOptions"
                            id="inlineRadio1"
                            value="option1" />
                          <label class="form-check-label" for="inlineRadio1">1</label>
                        </div>
                        <div class="form-check form-check-inline">
                          <input
                            class="form-check-input"
                            type="radio"
                            name="inlineRadioOptions"
                            id="inlineRadio2"
                            value="option2" />
                          <label class="form-check-label" for="inlineRadio2">2</label>
                        </div>
                        <div class="form-check form-check-inline">
                          <input
                            class="form-check-input"
                            type="radio"
                            name="inlineRadioOptions"
                            id="inlineRadio3"
                            value="option3"
                            disabled />
                          <label class="form-check-label" for="inlineRadio3">3 (disabled)</label>
                        </div>
                      </div>
                    </div>
                    <hr class="m-0" />
                    <!-- Checkboxes & Radio Colors -->
                    <div class="row row-bordered g-0">
                      <div class="col-md p-4">
                        <small class="text-light fw-medium d-block">Checkboxes Colors</small>

                        <div class="form-check form-check-primary mt-3">
                          <input class="form-check-input" type="checkbox" value="" id="customCheckPrimary" checked />
                          <label class="form-check-label" for="customCheckPrimary">Primary</label>
                        </div>
                        <div class="form-check form-check-secondary">
                          <input class="form-check-input" type="checkbox" value="" id="customCheckSecondary" checked />
                          <label class="form-check-label" for="customCheckSecondary">Secondary</label>
                        </div>
                        <div class="form-check form-check-success">
                          <input class="form-check-input" type="checkbox" value="" id="customCheckSuccess" checked />
                          <label class="form-check-label" for="customCheckSuccess">Success</label>
                        </div>
                        <div class="form-check form-check-danger">
                          <input class="form-check-input" type="checkbox" value="" id="customCheckDanger" checked />
                          <label class="form-check-label" for="customCheckDanger">Danger</label>
                        </div>
                        <div class="form-check form-check-warning">
                          <input class="form-check-input" type="checkbox" value="" id="customCheckWarning" checked />
                          <label class="form-check-label" for="customCheckWarning"> Warning </label>
                        </div>
                        <div class="form-check form-check-info">
                          <input class="form-check-input" type="checkbox" value="" id="customCheckInfo" checked />
                          <label class="form-check-label" for="customCheckInfo"> Info </label>
                        </div>
                        <div class="form-check form-check-dark">
                          <input class="form-check-input" type="checkbox" value="" id="customCheckDark" checked />
                          <label class="form-check-label" for="customCheckDark"> Dark </label>
                        </div>
                      </div>
                      <div class="col-md p-4">
                        <small class="text-light fw-medium d-block">Radio Color</small>
                        <div class="form-check form-check-primary mt-3">
                          <input
                            name="customRadioPrimary"
                            class="form-check-input"
                            type="radio"
                            value=""
                            id="customRadioPrimary"
                            checked />
                          <label class="form-check-label" for="customRadioPrimary"> Primary </label>
                        </div>
                        <div class="form-check form-check-secondary">
                          <input
                            name="customRadioSecondary"
                            class="form-check-input"
                            type="radio"
                            value=""
                            id="customRadioSecondary"
                            checked />
                          <label class="form-check-label" for="customRadioSecondary"> Secondary </label>
                        </div>
                        <div class="form-check form-check-success">
                          <input
                            name="customRadioSuccess"
                            class="form-check-input"
                            type="radio"
                            value=""
                            id="customRadioSuccess"
                            checked />
                          <label class="form-check-label" for="customRadioSuccess"> Success </label>
                        </div>
                        <div class="form-check form-check-danger">
                          <input
                            name="customRadioDanger"
                            class="form-check-input"
                            type="radio"
                            value=""
                            id="customRadioDanger"
                            checked />
                          <label class="form-check-label" for="customRadioDanger"> Danger </label>
                        </div>
                        <div class="form-check form-check-warning">
                          <input
                            name="customRadioWarning"
                            class="form-check-input"
                            type="radio"
                            value=""
                            id="customRadioWarning"
                            checked />
                          <label class="form-check-label" for="customRadioWarning"> Warning </label>
                        </div>
                        <div class="form-check form-check-info">
                          <input
                            name="customRadioInfo"
                            class="form-check-input"
                            type="radio"
                            value=""
                            id="customRadioInfo"
                            checked />
                          <label class="form-check-label" for="customRadioInfo"> Info </label>
                        </div>
                        <div class="form-check form-check-dark">
                          <input
                            name="customRadioDark"
                            class="form-check-input"
                            type="radio"
                            value=""
                            id="customRadioDark"
                            checked />
                          <label class="form-check-label" for="customRadioDark"> Dark </label>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Switches -->
                  <div class="card mb-4">
                    <h5 class="card-header">Switches</h5>
                    <div class="card-body">
                      <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault" />
                        <label class="form-check-label" for="flexSwitchCheckDefault"
                          >Default switch checkbox input</label
                        >
                      </div>
                      <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" checked />
                        <label class="form-check-label" for="flexSwitchCheckChecked"
                          >Checked switch checkbox input</label
                        >
                      </div>
                      <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckDisabled" disabled />
                        <label class="form-check-label" for="flexSwitchCheckDisabled"
                          >Disabled switch checkbox input</label
                        >
                      </div>
                      <div class="form-check form-switch">
                        <input
                          class="form-check-input"
                          type="checkbox"
                          id="flexSwitchCheckCheckedDisabled"
                          checked
                          disabled />
                        <label class="form-check-label" for="flexSwitchCheckCheckedDisabled"
                          >Disabled checked switch checkbox input</label
                        >
                      </div>
                    </div>
                  </div>

                </div>
          </div>

          <div class="col-12">
            <div class="card mb-4">
              <h5 class="card-header">CleaveJS Input Mask</h5>
              <div class="card-body">
                <div class="row">
                  <!-- Credit Card -->
                  <div class="col-xl-4 col-md-6 col-sm-12 mb-4">
                    <label class="form-label" for="creditCardMask">Credit Card</label>
                    <div class="input-group input-group-merge">
                      <input
                        type="text"
                        id="creditCardMask"
                        name="creditCardMask"
                        class="form-control credit-card-mask"
                        placeholder="1356 3215 6548 7898"
                        aria-describedby="creditCardMask2" />
                      <span class="input-group-text cursor-pointer p-1" id="creditCardMask2"
                        ><span class="card-type"></span
                      ></span>
                    </div>
                  </div>
                  <!-- Phone Number -->
                  <div class="col-xl-4 col-md-6 col-sm-12 mb-4">
                    <label class="form-label" for="phone-number-mask">Phone Number</label>
                    <div class="input-group">
                      <span class="input-group-text">US (+1)</span>
                      <input
                        type="text"
                        id="phone-number-mask"
                        class="form-control phone-number-mask"
                        placeholder="202 555 0111" />
                    </div>
                  </div>
                  <!-- Date -->
                  <div class="col-xl-4 col-md-6 col-sm-12 mb-4">
                    <label class="form-label" for="date-mask">Date</label>
                    <input type="text" id="date-mask" class="form-control date-mask" placeholder="YYYY-MM-DD" />
                  </div>
                  <!-- Time -->
                  <div class="col-xl-4 col-md-6 col-sm-12 mb-4">
                    <label class="form-label" for="time-mask">Time</label>
                    <input type="text" id="time-mask" class="form-control time-mask" placeholder="hh:mm:ss" />
                  </div>
                  <!-- Numeral Formatting -->
                  <div class="col-xl-4 col-md-6 col-sm-12 mb-4">
                    <label class="form-label" for="numeral-mask">Numeral formatting</label>
                    <input
                      type="text"
                      id="numeral-mask"
                      class="form-control numeral-mask"
                      placeholder="Enter Numeral" />
                  </div>
                  <!-- Blocks -->
                  <div class="col-xl-4 col-md-6 col-sm-12 mb-4">
                    <label class="form-label" for="block-mask">Blocks</label>
                    <input
                      type="text"
                      id="block-mask"
                      class="form-control block-mask"
                      placeholder="Blocks [4, 3, 3]" />
                  </div>
                  <!-- Delimiters -->
                  <div class="col-xl-4 col-md-6 col-sm-12 mb-4 mb-xl-0">
                    <label class="form-label" for="delimiter-mask">Delimiters</label>
                    <input
                      type="text"
                      id="delimiter-mask"
                      class="form-control delimiter-mask"
                      placeholder="Delimiter: '.'" />
                  </div>
                  <!-- Custom Delimiters -->
                  <div class="col-xl-4 col-md-6 col-sm-12 mb-4 mb-xl-0">
                    <label class="form-label" for="custom-delimiter-mask">Custom Delimiters</label>
                    <input
                      type="text"
                      id="custom-delimiter-mask"
                      class="form-control custom-delimiter-mask"
                      placeholder="Delimiter: ['.', '.', '-']" />
                  </div>
                  <!-- Prefix -->
                  <div class="col-xl-4 col-md-6 col-sm-12">
                    <label class="form-label" for="prefix-mask">Prefix</label>
                    <input type="text" id="prefix-mask" class="form-control prefix-mask" />
                  </div>
                </div>
              </div>
            </div>
          </div>
      
          <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="py-3 mb-4"><span class="text-muted fw-light">Forms /</span> Pickers</h4>

              <div class="row">
                <!-- Flat Picker -->
                <div class="col-12 mb-4">
                  <div class="card">
                    <h5 class="card-header">Flatpickr</h5>
                    <div class="card-body">
                      <div class="row">
                        <!-- Date Picker-->
                        <div class="col-md-6 col-12 mb-4">
                          <label for="flatpickr-date" class="form-label">Date Picker</label>
                          <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="flatpickr-date" />
                        </div>
                        <!-- /Date Picker -->

                        <!-- Time Picker-->
                        <div class="col-md-6 col-12 mb-4">
                          <label for="flatpickr-time" class="form-label">Time Picker</label>
                          <input type="text" class="form-control" placeholder="HH:MM" id="flatpickr-time" />
                        </div>
                        <!-- /Time Picker -->

                        <!-- Datetime Picker-->
                        <div class="col-md-6 col-12 mb-4">
                          <label for="flatpickr-datetime" class="form-label">Datetime Picker</label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder="YYYY-MM-DD HH:MM"
                            id="flatpickr-datetime" />
                        </div>
                        <!-- /Datetime Picker-->

                        <!-- Multiple Dates Picker-->
                        <div class="col-md-6 col-12 mb-4">
                          <label for="flatpickr-multi" class="form-label">Multiple Dates Picker</label>
                          <input type="text" class="form-control" placeholder="YYYY-MM-DD HH:MM" id="flatpickr-multi" />
                        </div>
                        <!-- /Multiple Dates Picker-->

                        <!-- Range Picker-->
                        <div class="col-md-6 col-12 mb-4">
                          <label for="flatpickr-range" class="form-label">Range Picker</label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder="YYYY-MM-DD to YYYY-MM-DD"
                            id="flatpickr-range" />
                        </div>
                        <!-- /Range Picker-->

                        <!-- Human Friendly Date Picker-->
                        <div class="col-md-6 col-12 mb-4">
                          <label for="flatpickr-human-friendly" class="form-label">Human Friendly Date Picker</label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder="Month DD, YYYY"
                            id="flatpickr-human-friendly" />
                        </div>
                        <!-- /Human Friendly Date Picker-->

                        <!-- Disabled Range-->
                        <div class="col-md-6 col-12 mb-md-0 mb-4">
                          <label for="flatpickr-disabled-range" class="form-label">Disabled Range</label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder="YYYY-MM-DD"
                            id="flatpickr-disabled-range" />
                        </div>
                        <!-- /Disabled Range-->

                        <!-- Inline Picker-->
                        <div class="col-md-6 col-12">
                          <label for="flatpickr-inline" class="form-label">Inline Picker</label>
                          <input type="text" class="form-control mb-1" placeholder="YYYY-MM-DD" id="flatpickr-inline" />
                        </div>
                        <!-- /Inline Picker-->
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /Flatpickr -->

                <!-- Bootstrap Datepicker -->
                <div class="col-12 mb-4">
                  <div class="card">
                    <h5 class="card-header">Bootstrap Datepicker</h5>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 col-12 mb-4">
                          <label for="bs-datepicker-basic" class="form-label">Basic</label>
                          <input type="text" id="bs-datepicker-basic" placeholder="MM/DD/YYYY" class="form-control" />
                        </div>
                        <div class="col-md-6 col-12 mb-4">
                          <label for="bs-datepicker-format" class="form-label">Format</label>
                          <input type="text" id="bs-datepicker-format" placeholder="DD/MM/YYYY" class="form-control" />
                        </div>
                        <div class="col-md-6 col-12 mb-4">
                          <label for="dateRangePicker" class="form-label">Date Range</label>
                          <div class="input-group input-daterange" id="bs-datepicker-daterange">
                            <input type="text" id="dateRangePicker" placeholder="MM/DD/YYYY" class="form-control" />
                            <span class="input-group-text">to</span>
                            <input type="text" placeholder="MM/DD/YYYY" class="form-control" />
                          </div>
                        </div>
                        <div class="col-md-6 col-12 mb-4">
                          <label for="bs-datepicker-disabled-days" class="form-label">Disabled Days</label>
                          <input
                            type="text"
                            id="bs-datepicker-disabled-days"
                            placeholder="MM/DD/YYYY"
                            class="form-control" />
                        </div>
                        <div class="col-md-6 col-12 mb-4">
                          <label for="bs-datepicker-multidate" class="form-label">Multidate</label>
                          <input
                            type="text"
                            id="bs-datepicker-multidate"
                            placeholder="MM/DD/YYYY, MM/DD/YYYY"
                            class="form-control" />
                        </div>
                        <div class="col-md-6 col-12 mb-4">
                          <label for="bs-datepicker-options" class="form-label">Options</label>
                          <input type="text" id="bs-datepicker-options" placeholder="MM/DD/YYYY" class="form-control" />
                        </div>
                        <div class="col-md-6 col-12 mb-md-0 mb-4">
                          <label for="bs-datepicker-autoclose" class="form-label">Auto Close</label>
                          <input
                            type="text"
                            id="bs-datepicker-autoclose"
                            placeholder="MM/DD/YYYY"
                            class="form-control" />
                        </div>
                        <div class="col-md-6 col-12">
                          <label class="form-label">Inline</label>
                          <div id="bs-datepicker-inline"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /Bootstrap Datepicker -->

                <!-- Bootstrap Daterangepicker -->
                <div class="col-12 mb-4">
                  <div class="card">
                    <h5 class="card-header">Bootstrap Daterange Picker</h5>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 col-12 mb-4">
                          <label for="bs-rangepicker-basic" class="form-label">Basic</label>
                          <input type="text" id="bs-rangepicker-basic" class="form-control" />
                        </div>
                        <div class="col-md-6 col-12 mb-4">
                          <label for="bs-rangepicker-single" class="form-label">Single Picker</label>
                          <input type="text" id="bs-rangepicker-single" class="form-control" />
                        </div>
                        <div class="col-md-6 col-12 mb-4">
                          <label for="bs-rangepicker-time" class="form-label">With Time Picker</label>
                          <input type="text" id="bs-rangepicker-time" class="form-control" />
                        </div>
                        <div class="col-md-6 col-12 mb-4">
                          <label for="bs-rangepicker-range" class="form-label">Ranges</label>
                          <input type="text" id="bs-rangepicker-range" class="form-control" />
                        </div>
                        <div class="col-md-6 col-12 mb-md-0 mb-4">
                          <label for="bs-rangepicker-week-num" class="form-label">Week Numbers</label>
                          <input type="text" id="bs-rangepicker-week-num" class="form-control" />
                        </div>
                        <div class="col-md-6 col-12">
                          <label for="bs-rangepicker-dropdown" class="form-label">Month & Year Dropdown</label>
                          <input type="text" id="bs-rangepicker-dropdown" class="form-control" />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /Bootstrap Daterangepicker -->

                <!-- jQuery Timepicker -->
                <div class="col-12 mb-4">
                  <div class="card">
                    <h5 class="card-header">jQuery Timepicker</h5>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 col-12 mb-4">
                          <label for="timepicker-basic" class="form-label">Basic</label>
                          <input type="text" id="timepicker-basic" placeholder="HH:MMam" class="form-control" />
                        </div>
                        <div class="col-md-6 col-12 mb-4">
                          <label for="timepicker-min-max" class="form-label">Min-Max</label>
                          <input type="text" id="timepicker-min-max" placeholder="HH:MMam" class="form-control" />
                        </div>
                        <div class="col-md-6 col-12 mb-4">
                          <label for="timepicker-disabled-times" class="form-label">Disabled Times</label>
                          <input
                            type="text"
                            id="timepicker-disabled-times"
                            placeholder="HH:MMam"
                            class="form-control" />
                        </div>
                        <div class="col-md-6 col-12 mb-4">
                          <label for="timepicker-format" class="form-label">Format</label>
                          <input type="text" id="timepicker-format" placeholder="HH:MM:SS" class="form-control" />
                        </div>
                        <div class="col-md-6 col-12 mb-md-0 mb-4">
                          <label for="timepicker-step" class="form-label">Step</label>
                          <input type="text" id="timepicker-step" placeholder="HH:MMam" class="form-control" />
                        </div>
                        <div class="col-md-6 col-12">
                          <label for="timepicker-24hours" class="form-label">24 Hours Format</label>
                          <input type="text" id="timepicker-24hours" placeholder="20:00:00" class="form-control" />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /jQuery Timepicker -->

                <!-- Color Picker -->
                <div class="col-12">
                  <div class="card">
                    <h5 class="card-header">Color Picker</h5>
                    <div class="card-body">
                      <div class="row">
                        <div class="classic col col-sm-3 col-lg-2">
                          <p>Classic</p>
                          <div id="color-picker-classic"></div>
                        </div>
                        <div class="monolith col col-sm-3 col-lg-2">
                          <p>Monolith</p>
                          <div id="color-picker-monolith"></div>
                        </div>
                        <div class="nano col col-sm-3 col-lg-2">
                          <p>Nano</p>
                          <div id="color-picker-nano"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /Color Picker-->
              </div>
            </div>

            <div class="card">
                <h5 class="card-header">Responsive Table</h5>
                <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead>
                      <tr class="text-nowrap">
                        <th>#</th>
                        <th>Table heading</th>
                        <th>Table heading</th>
                        <th>Table heading</th>
                        <th>Table heading</th>
                        <th>Table heading</th>
                        <th>Table heading</th>
                        <th>Table heading</th>
                        <th>Table heading</th>
                        <th>Table heading</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      <tr>
                        <th scope="row">1</th>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                      </tr>
                      <tr>
                        <th scope="row">2</th>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                      </tr>
                      <tr>
                        <th scope="row">3</th>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                        <td>Table cell</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="py-3 mb-4"><span class="text-muted fw-light">DataTables /</span> Basic</h4>

              <!-- DataTable with Buttons -->
              <div class="card">
                <div class="card-datatable table-responsive pt-0">
                  <table class="datatables-basic table">
                    <thead>
                      <tr>
                        <th></th>
                        <th></th>
                        <th>id</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Salary</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              </div>
              <!-- Modal to add new record -->
              <div class="offcanvas offcanvas-end" id="add-new-record">
                <div class="offcanvas-header border-bottom">
                  <h5 class="offcanvas-title" id="exampleModalLabel">New Record</h5>
                  <button
                    type="button"
                    class="btn-close text-reset"
                    data-bs-dismiss="offcanvas"
                    aria-label="Close"></button>
                </div>
                <div class="offcanvas-body flex-grow-1">
                  <form class="add-new-record pt-0 row g-2" id="form-add-new-record" onsubmit="return false">
                    <div class="col-sm-12">
                      <label class="form-label" for="basicFullname">Full Name</label>
                      <div class="input-group input-group-merge">
                        <span id="basicFullname2" class="input-group-text"><i class="ti ti-user"></i></span>
                        <input
                          type="text"
                          id="basicFullname"
                          class="form-control dt-full-name"
                          name="basicFullname"
                          placeholder="John Doe"
                          aria-label="John Doe"
                          aria-describedby="basicFullname2" />
                      </div>
                    </div>
                    <div class="col-sm-12">
                      <label class="form-label" for="basicPost">Post</label>
                      <div class="input-group input-group-merge">
                        <span id="basicPost2" class="input-group-text"><i class="ti ti-briefcase"></i></span>
                        <input
                          type="text"
                          id="basicPost"
                          name="basicPost"
                          class="form-control dt-post"
                          placeholder="Web Developer"
                          aria-label="Web Developer"
                          aria-describedby="basicPost2" />
                      </div>
                    </div>
                    <div class="col-sm-12">
                      <label class="form-label" for="basicEmail">Email</label>
                      <div class="input-group input-group-merge">
                        <span class="input-group-text"><i class="ti ti-mail"></i></span>
                        <input
                          type="text"
                          id="basicEmail"
                          name="basicEmail"
                          class="form-control dt-email"
                          placeholder="john.doe@example.com"
                          aria-label="john.doe@example.com" />
                      </div>
                      <div class="form-text">You can use letters, numbers & periods</div>
                    </div>
                    <div class="col-sm-12">
                      <label class="form-label" for="basicDate">Joining Date</label>
                      <div class="input-group input-group-merge">
                        <span id="basicDate2" class="input-group-text"><i class="ti ti-calendar"></i></span>
                        <input
                          type="text"
                          class="form-control dt-date"
                          id="basicDate"
                          name="basicDate"
                          aria-describedby="basicDate2"
                          placeholder="MM/DD/YYYY"
                          aria-label="MM/DD/YYYY" />
                      </div>
                    </div>
                    <div class="col-sm-12">
                      <label class="form-label" for="basicSalary">Salary</label>
                      <div class="input-group input-group-merge">
                        <span id="basicSalary2" class="input-group-text"><i class="ti ti-currency-dollar"></i></span>
                        <input
                          type="number"
                          id="basicSalary"
                          name="basicSalary"
                          class="form-control dt-salary"
                          placeholder="12000"
                          aria-label="12000"
                          aria-describedby="basicSalary2" />
                      </div>
                    </div>
                    <div class="col-sm-12">
                      <button type="submit" class="btn btn-primary data-submit me-sm-3 me-1">Submit</button>
                      <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">Cancel</button>
                    </div>
                  </form>
                </div>
              </div>
              <!--/ DataTable with Buttons -->

              <hr class="my-5" />

              <!-- Complex Headers -->
              <div class="card">
                <h5 class="card-header">Complex Headers</h5>
                <div class="card-datatable text-nowrap">
                  <table class="dt-complex-header table table-bordered">
                    <thead>
                      <tr>
                        <th rowspan="2">Name</th>
                        <th colspan="2">Contact</th>
                        <th colspan="3">HR Information</th>
                        <th rowspan="2">Action</th>
                      </tr>
                      <tr>
                        <th>E-mail</th>
                        <th>City</th>
                        <th>Position</th>
                        <th>Salary</th>
                        <th class="border-1">Status</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              </div>
              <!--/ Complex Headers -->

              <hr class="my-5" />

              <!-- Row grouping -->
              <div class="card">
                <h5 class="card-header">Row Grouping</h5>
                <div class="card-datatable table-responsive">
                  <table class="dt-row-grouping table">
                    <thead>
                      <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Email</th>
                        <th>City</th>
                        <th>Date</th>
                        <th>Salary</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Email</th>
                        <th>City</th>
                        <th>Date</th>
                        <th>Salary</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
              <!--/ Row grouping -->

              <hr class="my-5" />

              <!-- Multilingual -->
              <div class="card">
                <h5 class="card-header">Multilingual</h5>
                <div class="card-datatable table-responsive">
                  <table class="dt-multilingual table">
                    <thead>
                      <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Salary</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              </div>
              <!--/ Multilingual -->
            </div>

            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="py-3 mb-4"><span class="text-muted fw-light">DataTables /</span> Advanced</h4>

              <!-- Ajax Sourced Server-side -->
              <div class="card">
                <h5 class="card-header">Ajax Sourced Server-side</h5>
                <div class="card-datatable text-nowrap">
                  <table class="datatables-ajax table">
                    <thead>
                      <tr>
                        <th>Full name</th>
                        <th>Email</th>
                        <th>Position</th>
                        <th>Office</th>
                        <th>Start date</th>
                        <th>Salary</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              </div>
              <!--/ Ajax Sourced Server-side -->

              <hr class="my-5" />

              <!-- Column Search -->
              <div class="card">
                <h5 class="card-header">Column Search</h5>
                <div class="card-datatable text-nowrap">
                  <table class="dt-column-search table">
                    <thead>
                      <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Post</th>
                        <th>City</th>
                        <th>Date</th>
                        <th>Salary</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Post</th>
                        <th>City</th>
                        <th>Date</th>
                        <th>Salary</th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
              <!--/ Column Search -->

              <hr class="my-5" />

              <!-- Advanced Search -->
              <div class="card">
                <h5 class="card-header">Advanced Search</h5>
                <!--Search Form -->
                <div class="card-body">
                  <form class="dt_adv_search" method="GET">
                    <div class="row">
                      <div class="col-12">
                        <div class="row g-3">
                          <div class="col-12 col-sm-6 col-lg-4">
                            <label class="form-label">Name:</label>
                            <input
                              type="text"
                              class="form-control dt-input dt-full-name"
                              data-column="1"
                              placeholder="Alaric Beslier"
                              data-column-index="0" />
                          </div>
                          <div class="col-12 col-sm-6 col-lg-4">
                            <label class="form-label">Email:</label>
                            <input
                              type="text"
                              class="form-control dt-input"
                              data-column="2"
                              placeholder="demo@example.com"
                              data-column-index="1" />
                          </div>
                          <div class="col-12 col-sm-6 col-lg-4">
                            <label class="form-label">Post:</label>
                            <input
                              type="text"
                              class="form-control dt-input"
                              data-column="3"
                              placeholder="Web designer"
                              data-column-index="2" />
                          </div>
                          <div class="col-12 col-sm-6 col-lg-4">
                            <label class="form-label">City:</label>
                            <input
                              type="text"
                              class="form-control dt-input"
                              data-column="4"
                              placeholder="Balky"
                              data-column-index="3" />
                          </div>
                          <div class="col-12 col-sm-6 col-lg-4">
                            <label class="form-label">Date:</label>
                            <div class="mb-0">
                              <input
                                type="text"
                                class="form-control dt-date flatpickr-range dt-input"
                                data-column="5"
                                placeholder="StartDate to EndDate"
                                data-column-index="4"
                                name="dt_date" />
                              <input
                                type="hidden"
                                class="form-control dt-date start_date dt-input"
                                data-column="5"
                                data-column-index="4"
                                name="value_from_start_date" />
                              <input
                                type="hidden"
                                class="form-control dt-date end_date dt-input"
                                name="value_from_end_date"
                                data-column="5"
                                data-column-index="4" />
                            </div>
                          </div>
                          <div class="col-12 col-sm-6 col-lg-4">
                            <label class="form-label">Salary:</label>
                            <input
                              type="text"
                              class="form-control dt-input"
                              data-column="6"
                              placeholder="10000"
                              data-column-index="5" />
                          </div>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
                <hr class="mt-0" />
                <div class="card-datatable table-responsive">
                  <table class="dt-advanced-search table">
                    <thead>
                      <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Post</th>
                        <th>City</th>
                        <th>Date</th>
                        <th>Salary</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Post</th>
                        <th>City</th>
                        <th>Date</th>
                        <th>Salary</th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
              <!--/ Advanced Search -->

              <hr class="my-5" />

              <!-- Responsive Datatable -->
              <div class="card">
                <h5 class="card-header">Responsive Datatable</h5>
                <div class="card-datatable table-responsive">
                  <table class="dt-responsive table">
                    <thead>
                      <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Post</th>
                        <th>City</th>
                        <th>Date</th>
                        <th>Salary</th>
                        <th>Age</th>
                        <th>Experience</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Post</th>
                        <th>City</th>
                        <th>Date</th>
                        <th>Salary</th>
                        <th>Age</th>
                        <th>Experience</th>
                        <th>Status</th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
              <!--/ Responsive Datatable -->
            </div>

            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="py-3 mb-4"><span class="text-muted fw-light">DataTables /</span> Extensions</h4>

              <!-- Scrollable -->
              <div class="card">
                <h5 class="card-header">Scrollable Table</h5>
                <div class="card-datatable text-nowrap">
                  <table class="dt-scrollableTable table">
                    <thead>
                      <tr>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Email</th>
                        <th>City</th>
                        <th>Date</th>
                        <th>Salary</th>
                        <th>Age</th>
                        <th>Experience</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              </div>
              <!--/ Scrollable -->

              <hr class="my-5" />

              <!-- Fixed Header -->
              <div class="card">
                <h5 class="card-header">Fixed Header</h5>
                <div class="card-datatable table-responsive">
                  <table class="dt-fixedheader table">
                    <thead>
                      <tr>
                        <th></th>
                        <th></th>
                        <th>id</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Salary</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th></th>
                        <th></th>
                        <th>id</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Salary</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
              <!--/ Fixed Header -->

              <hr class="my-5" />

              <!-- Fixed Columns -->
              <div class="card">
                <h5 class="card-header">Fixed Columns</h5>
                <div class="card-datatable text-nowrap">
                  <table class="dt-fixedcolumns table table-bordered">
                    <thead>
                      <tr>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Email</th>
                        <th>City</th>
                        <th>Date</th>
                        <th>Salary</th>
                        <th>Age</th>
                        <th>Experience</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              </div>
              <!--/ Fixed Columns -->

              <hr class="my-5" />

              <!-- Select -->
              <div class="card">
                <h5 class="card-header">Select</h5>
                <div class="card-datatable dataTable_select text-nowrap">
                  <table class="dt-select-table table">
                    <thead>
                      <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Email</th>
                        <th>City</th>
                        <th>Date</th>
                        <th>Salary</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              </div>
              <!--/ Select -->
            </div>
@endsection

@push('styles')
        <!-- Form Validation -->
    <link rel="stylesheet" href="{{ asset('assets') }}/vendor/libs/@form-validation/form-validation.css" />
@endpush
@push('scripts')

    <!-- Form Validation -->
    <script src="{{ asset('assets') }}/vendor/libs/@form-validation/popular.js"></script>
    <script src="{{ asset('assets') }}/vendor/libs/@form-validation/bootstrap5.js"></script>
    <script src="{{ asset('assets') }}/vendor/libs/@form-validation/auto-focus.js"></script>

    <!-- Page JS -->
    <script src="{{ asset('assets') }}/js/extended-ui-sweetalert2.js"></script>
    <script src="{{ asset('assets') }}/js/forms-selects.js"></script>
    <script src="{{ asset('assets') }}/js/forms-typeahead.js"></script>
    <script src="{{ asset('assets') }}/js/ui-toasts.js"></script>
    <script src="{{ asset('assets') }}/js/extended-ui-blockui.js"></script>
    <script src="{{ asset('assets') }}/js/extended-ui-tour.js"></script>
    <script src="{{ asset('assets') }}/js/forms-pickers.js"></script>
    <script src="{{ asset('assets') }}/js/tables-datatables-basic.js"></script>
    <script src="{{ asset('assets') }}/js/tables-datatables-advanced.js"></script>
    <script src="{{ asset('assets') }}/js/tables-datatables-extensions.js"></script>
    
    
  <script>
    
  </script>
@endpush