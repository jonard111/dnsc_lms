<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../Admin/style.css">
</head>

<body class="bg-light d-flex">
    
    <input type="checkbox" id="sidebar-toggle">

    <div class="sidebar">
        <h2 class="h4 mb-4 text-center">Book Categories</h2>
        <hr>
        <nav class="nav flex-column text-start">
            <a href="#education" class="nav-link">
                <i class="fas fa-book me-2"></i> Education & Learning
            </a>
            <a href="#science" class="nav-link">
                <i class="fas fa-atom me-2"></i> Science & Technology
            </a>
            <a href="#literature" class="nav-link">
                <i class="fas fa-feather-alt me-2"></i> Literature / Fiction
            </a>
            <a href="#history" class="nav-link">
                <i class="fas fa-landmark me-2"></i> History
            </a>
            <a href="#selfhelp" class="nav-link">
                <i class="fas fa-lightbulb me-2"></i> Self-Help / Motivation
            </a>
            <a href="manage_books.php" class="nav-link active">
                <i class="fas fa-sign-out-alt me-2 text-danger"></i> Back
            </a>
        </nav>
    </div>

    <div class="content flex-grow-1 p-4">
        
       <div class="top-header d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">

    <div class="d-flex align-items-center gap-2 flex-grow-1 me-3"> 
        
        <label for="sidebar-toggle" class="toggle-btn d-lg-none">☰</label>

        <div class="input-group">
            <input type="text" class="form-control" placeholder="Search book">
            <button class="btn btn-outline-secondary" type="button"><i class="fas fa-search"></i></button>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        <div class="d-flex flex-column text-end">
            <span class="fw-bold fs-6">Library MS</span> <small class="text-muted" style="font-size:0.85rem;">Management System</small>
        </div>
        <img src="../images/dnsc_logo.png" alt="DNSC Logo" style="height:50px;">
    </div>
  </div>


        <section id="education"> 
            <div class="section-header d-flex flex-wrap justify-content-between align-items-center mb-3">
                <h3 class="mb-2 mb-md-0">Education & Learning</h3>
                <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#addBookModal">
              <i class="fas fa-plus-circle"></i> Add New Book

              </button>
            </div>

            <div class="row row-cols-2 row-cols-md-6 g-3">
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 4</span>
                        <img src="../images/bookcover1.jpg" class="card-img-top" alt="How to Study Smart" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">How to Study Smart</h5>
                            <small class="card-subtitle text-muted">Adam Robinson</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 3</span>
                        <img src="../images/bookcover2.jpg" class="card-img-top" alt="Mindset" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">Mindset</h5>
                            <small class="card-subtitle text-muted">Carol S. Dweck</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 5</span>
                        <img src="../images/bookcover3.jpg" class="card-img-top" alt="Make It Stick" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">Make It Stick</h5>
                            <small class="card-subtitle text-muted">Peter C. Brown</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 4</span>
                        <img src="../images/bookcover2.jpg" class="card-img-top" alt="The Learning Habit" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">The Learning Habit</h5>
                            <small class="card-subtitle text-muted">Stephanie Donaldson-Pressman</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <hr>

        <section id="science">
            <div class="section-header d-flex flex-wrap justify-content-between align-items-center mb-3">
                <h3 class="mb-2 mb-md-0">Science & Technology</h3>
            </div>
            <div class="row row-cols-2 row-cols-md-6 g-3">
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 6</span>
                        <img src="../images/bookcover2.jpg" class="card-img-top" alt="Brief History of Time" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">History of Time</h5>
                            <small class="card-subtitle text-muted">Stephen Hawking</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 3</span>
                        <img src="../images/bookcover1.jpg" class="card-img-top" alt="Astrophysics for People in a Hurry" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">Astrophysics for People in a Hurry</h5>
                            <small class="card-subtitle text-muted">Neil deGrasse Tyson</small> <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 1</span>
                        <img src="../images/bookcover3.jpg" class="card-img-top" alt="The Selfish Gene" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">The Selfish Gene</h5>
                            <small class="card-subtitle text-muted">Richard Dawkins</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 9</span>
                        <img src="../images/bookcover2.jpg" class="card-img-top" alt="The Code Book" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">The Code Book</h5>
                            <small class="card-subtitle text-muted">Simon Singh</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <hr>

        <section id="literature">
            <div class="section-header d-flex flex-wrap justify-content-between align-items-center mb-3">
                <h3 class="mb-2 mb-md-0">Literature / Fiction</h3>
            </div>
            <div class="row row-cols-2 row-cols-md-6 g-3">
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 5</span>
                        <img src="../images/bookcover1.jpg" class="card-img-top" alt="To Kill a Mockingbird" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">To Kill a Mockingbird</h5>
                            <small class="card-subtitle text-muted">Harper Lee</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 6</span>
                        <img src="../images/bookcover3.jpg" class="card-img-top" alt="The Great Gatsby" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">The Great Gatsby</h5>
                            <small class="card-subtitle text-muted">F. Scott Fitzgerald</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 8</span>
                        <img src="../images/bookcover1.jpg" class="card-img-top" alt="1984" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">1984</h5>
                            <small class="card-subtitle text-muted">George Orwell</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 3</span>
                        <img src="../images/bookcover2.jpg" class="card-img-top" alt="The Catcher in the Rye" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">The Catcher in the Rye</h5>
                            <small class="card-subtitle text-muted">J.D. Salinger</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <hr>

        <section id="history">
            <div class="section-header d-flex flex-wrap justify-content-between align-items-center mb-3">
                <h3 class="mb-2 mb-md-0">History</h3>
            </div>
            <div class="row row-cols-2 row-cols-md-6 g-3">
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 2</span>
                        <img src="../images/bookcover2.jpg" class="card-img-top" alt="Sapiens" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">History of Humankind</h5>
                            <small class="card-subtitle text-muted">Yuval Noah Harari</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 8</span>
                        <img src="../images/bookcover1.jpg" class="card-img-top" alt="Guns, Germs, and Steel" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">Guns, Germs, and Steel</h5>
                            <small class="card-subtitle text-muted">Jared Diamond</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 5</span>
                        <img src="../images/bookcover3.jpg" class="card-img-top" alt="The Diary of a Young Girl" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">The Diary of a Young Girl</h5>
                            <small class="card-subtitle text-muted">Anne Frank</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 1</span>
                        <img src="../images/bookcover2.jpg" class="card-img-top" alt="The Second World War" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">The Second World War</h5>
                            <small class="card-subtitle text-muted">Antony Beevor</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <hr>

        <section id="selfhelp">
            <div class="section-header d-flex flex-wrap justify-content-between align-items-center mb-3 ">
                <h3 class="mb-2 mb-md-0">Self-Help / Motivation</h3>
            </div>
            <div class="row row-cols-2 row-cols-md-6 g-3">
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 5</span>
                        <img src="../images/bookcover1.jpg" class="card-img-top" alt="Atomic Habits" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">Atomic Habits</h5>
                            <small class="card-subtitle text-muted">James Clear</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 4</span>
                        <img src="../images/bookcover3.jpg" class="card-img-top" alt="The 7 Habits" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">The 7 Habits </h5>
                            <small class="card-subtitle text-muted">Stephen R. Covey</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 5</span>
                        <img src="../images/bookcover2.jpg" class="card-img-top" alt="The Power of Now" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">The Power of Now</h5>
                            <small class="card-subtitle text-muted">Eckhart Tolle</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card card-wrapper shadow dashboard-card">
                        <span class="badge-status badge-completed">Borrowed: 9</span>
                        <img src="../images/bookcover3.jpg" class="card-img-top" alt="You Are a Badass" />
                        <div class="card-body p-2">
                            <h5 class="card-title mb-1">You Are a Badass</h5>
                            <small class="card-subtitle text-muted">Jen Sincero</small>
                             <div class="mt-2 d-flex justify-content-center">
                                <div class="btn-group" role="group">
                                  <button class="btn btn-sm btn-outline-success" title="Edit"><i class="fas fa-edit"></i></button>
                                  <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div> 

<!--for add new book modal-->
   <div class="modal fade" id="addBookModal" tabindex="-1" aria-labelledby="addBookModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            
            <div class="modal-header">
                <h5 class="modal-title" id="addBookModalLabel">
                    <i class="fas fa-book-medical me-2 text-success"></i> Add New Book Inventory
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="addNewBookForm" enctype="multipart/form-data"> <div class="modal-body">
                    
                    <div class="mb-3">
                        <label for="bookTitle" class="form-label">Book Title</label>
                        <input type="text" class="form-control" id="bookTitle" placeholder="Enter the exact title" required>
                    </div>

                    <div class="mb-3">
                        <label for="bookAuthor" class="form-label">Author Name</label>
                        <input type="text" class="form-control" id="bookAuthor" placeholder="e.g., James Clear" required>
                    </div>

                    <div class="mb-3">
                        <label for="bookIsbn" class="form-label">ISBN-13</label>
                        <input type="text" class="form-control" id="bookIsbn" placeholder="e.g., 978-0735211292">
                    </div>

                    <div class="mb-3">
                        <label for="bookCover" class="form-label">Book Cover Image</label>
                        <input class="form-control" type="file" id="bookCover" name="bookCover" accept="image/jpeg, image/png, image/webp">
                        <div class="form-text">Accepted formats: JPG, PNG, WEBP. Max size: 2MB.</div>
                    </div>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="bookCategory" class="form-label">Category</label>
                            <select class="form-select" id="bookCategory" required>
                                <option selected disabled value="">Choose...</option>
                                <option>Fiction</option>
                                <option>Science</option>
                                <option>History</option>
                                <option>Technology</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="numCopies" class="form-label">Number of Copies</label>
                            <input type="number" class="form-control" id="numCopies" min="1" value="1" required>
                        </div>
                    </div>
                    
                    <div class="mb-0">
                        <label for="bookPublisher" class="form-label">Publisher</label>
                        <input type="text" class="form-control" id="bookPublisher" placeholder="e.g., Penguin Books">
                    </div>

                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-plus-circle me-2"></i> Add Book
                    </button>
                </div>
            </form>
            
        </div>
    </div>
</div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>