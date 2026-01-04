<?php require_once('config.php'); ?>
<!DOCTYPE html>
<html lang="en">
<?php require_once('inc/header.php') ?>
<body>
<?php $page = isset($_GET['p']) ? $_GET['p'] : 'home';  ?>

<style>
/* Modern Modal Styles */
.modal-content-modern {
    border-radius: 12px;
    border: none;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    overflow: hidden;
}

.modal-header-modern {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem;
    border: none;
}

.modal-header-modern .modal-title {
    font-weight: 600;
    font-size: 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.modal-header-modern .close,
.modal-header-modern .btn-close {
    color: white;
    opacity: 1;
    text-shadow: none;
    font-size: 1.5rem;
    transition: all 0.3s ease;
}

.modal-header-modern .close:hover,
.modal-header-modern .btn-close:hover {
    transform: rotate(90deg);
    opacity: 0.8;
}

.modal-body-modern {
    padding: 2rem;
    background: white;
}

.modal-footer-modern {
    padding: 1.25rem 2rem;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
    border-radius: 0 0 12px 12px;
}

.btn-modern-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 0.65rem 1.5rem;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);
}

.btn-modern-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(102, 126, 234, 0.4);
    color: white;
}

.btn-modern-secondary {
    background: white;
    color: #667eea;
    border: 2px solid #667eea;
    padding: 0.65rem 1.5rem;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-modern-secondary:hover {
    background: #f0f4ff;
    color: #667eea;
    border-color: #667eea;
}

.btn-modern-danger {
    background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
    color: white;
    border: none;
    padding: 0.65rem 1.5rem;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(235, 51, 73, 0.3);
}

.btn-modern-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(235, 51, 73, 0.4);
    color: white;
}

.modal-dialog-modern {
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        transform: translateY(-50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.modal-backdrop-modern {
    background-color: rgba(102, 126, 234, 0.2);
}

/* Confirmation Modal Specific */
#delete_content {
    padding: 1rem;
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    border-radius: 6px;
    margin: 1rem 0;
}

/* Viewer Modal */
.viewer-modal-content {
    background: transparent;
    border: none;
    box-shadow: 0 10px 40px rgba(0,0,0,0.5);
}

.viewer-modal-content img {
    border-radius: 12px;
    max-width: 100%;
    height: auto;
}

.viewer-modal-content .btn-close {
    position: absolute;
    top: -40px;
    right: 0;
    background: white;
    color: #667eea;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-size: 1.2rem;
    cursor: pointer;
    transition: all 0.3s ease;
    z-index: 1;
}

.viewer-modal-content .btn-close:hover {
    background: #667eea;
    color: white;
    transform: scale(1.1);
}

/* Right Modal */
.modal-full-height .modal-content-modern {
    height: 100vh;
    border-radius: 0;
    margin: 0;
}

.modal-full-height {
    position: fixed;
    right: 0;
    top: 0;
    margin: 0;
}

.modal-full-height .modal-dialog {
    animation: slideInRight 0.3s ease-out;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
    }
    to {
        transform: translateX(0);
    }
}
</style>

<?php 
    if(!file_exists($page.".php") && !is_dir($page)){
        include '404.html';
    }else{
    if(is_dir($page))
        include $page.'/index.php';
    else
        include $page.'.php';

    }
?>
<?php require_once('inc/footer.php') ?>

<!-- Confirmation Modal -->
<div class="modal fade" id="confirm_modal" role='dialog'>
    <div class="modal-dialog modal-md modal-dialog-centered modal-dialog-modern" role="document">
        <div class="modal-content modal-content-modern">
            <div class="modal-header modal-header-modern">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-circle"></i>
                    Confirmation Required
                </h5>
            </div>
            <div class="modal-body modal-body-modern">
                <div id="delete_content"></div>
            </div>
            <div class="modal-footer modal-footer-modern">
                <button type="button" class="btn btn-modern-primary" id='confirm' onclick="">
                    <i class="fas fa-check mr-2"></i>Continue
                </button>
                <button type="button" class="btn btn-modern-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-2"></i>Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Universal Modal -->
<div class="modal fade" id="uni_modal" role='dialog'>
    <div class="modal-dialog rounded-0 modal-md modal-dialog-centered modal-dialog-modern" role="document">
        <div class="modal-content modal-content-modern">
            <div class="modal-header modal-header-modern">
                <h5 class="modal-title"></h5>
            </div>
            <div class="modal-body modal-body-modern">
            </div>
            <div class="modal-footer modal-footer-modern">
                <button type="button" class="btn btn-modern-primary" id='submit' onclick="$('#uni_modal form').submit()">
                    <i class="fas fa-save mr-2"></i>Save
                </button>
                <button type="button" class="btn btn-modern-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-2"></i>Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Right Side Modal -->
<div class="modal fade" id="uni_modal_right" role='dialog'>
    <div class="modal-dialog rounded-0 modal-full-height modal-md" role="document">
        <div class="modal-content modal-content-modern">
            <div class="modal-header modal-header-modern">
                <h5 class="modal-title"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span class="fa fa-arrow-right"></span>
                </button>
            </div>
            <div class="modal-body modal-body-modern">
            </div>
        </div>
    </div>
</div>

<!-- Image Viewer Modal -->
<div class="modal fade" id="viewer_modal" role='dialog'>
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content viewer-modal-content">
            <button type="button" class="btn-close" data-dismiss="modal">
                <span class="fa fa-times"></span>
            </button>
            <img src="" alt="">
        </div>
    </div>
</div>

</body>
</html>