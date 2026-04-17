<div class="vh-100 d-flex align-items-center justify-content-center overflow-hidden position-relative" 
     style="background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 100%);">
    
    <!-- Decorative background elements -->
    <div class="position-absolute translate-middle" style="top: 20%; left: 10%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(220,53,69,0.15) 0%, transparent 70%);"></div>
    <div class="position-absolute translate-middle" style="bottom: -10%; right: -5%; width: 500px; height: 500px; background: radial-gradient(circle, rgba(220,53,69,0.1) 0%, transparent 70%);"></div>

    <div class="text-center text-white position-relative z-1 animate-float px-4">
        <div class="mb-4">
            <span class="text-danger fw-black h4" style="letter-spacing: 8px; text-transform: uppercase; opacity: 0.9;">COOLEX</span>
            <div class="mx-auto mt-2" style="width: 40px; height: 1px; background: rgba(220,53,69,0.5);"></div>
        </div>
        <h1 class="display-1 fw-bolder mb-3" style="letter-spacing: -2px;">Elevate Your Collection</h1>
        <p class="lead fs-2 opacity-75 mb-5 mx-auto" style="max-width: 800px; font-weight: 300;">Experience the next generation of TCG marketplaces.<br>Authentic, Premium, Unmatched.</p>
        
        <div class="d-flex justify-content-center mt-2">
            <?php if (!$this->session->userdata('user_id')): ?>
                <a href="<?= site_url('Customer/register') ?>" class="modern-btn modern-btn-primary px-5 mx-2 py-3 shadow-lg" style="font-size: 1.1rem;">Get Started</a>
                <a href="<?= site_url('store') ?>" class="modern-btn btn-outline-light px-5 mx-2 py-3" style="border-radius: 50px; font-size: 1.1rem;">Browse All</a>
            <?php else: ?>
                <a href="<?= site_url('store') ?>" class="modern-btn modern-btn-primary px-5 mx-3 py-3 shadow-lg" style="font-size: 1.2rem; letter-spacing: 1px;">ENTER THE STORE ⚡</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    /* Ensure the body doesn't scroll on the splash page if desired, 
       but we keep it flexible in case they have footer */
    body.dashboard-index {
        overflow: hidden;
    }
    
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }

    .modern-btn {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-transform: uppercase;
        font-weight: 800;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
    .modern-btn-primary {
        background: #dc3545;
        color: white;
        border-radius: 50px;
        border: none;
    }
    
    .modern-btn:hover {
        transform: scale(1.05);
        filter: brightness(1.2);
    }
</style>

<style>
    /* Premium Hover Animations */
    .transition-hover {
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.3s ease;
    }
    .transition-hover:hover {
        transform: translateY(-10px);
        box-shadow: 0 1rem 3rem rgba(0,0,0,0.175)!important;
        cursor: pointer;
    }
    .border-dashed {
        border-style: dashed !important;
    }
</style>