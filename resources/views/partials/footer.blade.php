<!-- Modern Footer -->
<footer class="shadow-lg" style="background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%); color: white;">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-md-12 text-center mb-4">
                <div class="p-4 rounded-4"
                    style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
                    <h4 class="mb-3 fw-bold" style="color: #fff; text-shadow: 0 2px 4px rgba(0,0,0,0.3);">
                        <i class="fas fa-users me-2" style="color: #4ecdc4;"></i>Total Users Visited
                    </h4>
                    <div class="display-3 fw-bold mb-0" id="total-users-served"
                        style="background: linear-gradient(45deg, #ff6b6b, #4ecdc4); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; text-shadow: none;">
                        {{ $totalUserVisited }}
                    </div>
                </div>
            </div>
            <div class="col-md-12 text-center">
                <div class="pt-3" style="border-top: 1px solid rgba(255,255,255,0.2);">
                    <p class="mb-0" style="color: rgba(255,255,255,0.8);">
                        Copyright &copy;
                        <script>
                            document.write(new Date().getFullYear());
                        </script>
                        All rights reserved |
                        <span
                            style="background: linear-gradient(45deg, #ff6b6b, #4ecdc4); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: bold;">Aziz
                            Traders</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>
