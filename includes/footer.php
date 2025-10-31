        </div>
    </main>
    
    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <p class="mb-2">
                <i class="fas fa-fish"></i> <strong>Fish Care</strong> - মাছ চাষ ব্যবস্থাপনা সিস্টেম
            </p>
            <p class="mb-0 small">
                &copy; <?php echo date('Y'); ?> Fish Care. সর্বস্বত্ব সংরক্ষিত।
            </p>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
        
        // Confirm delete actions
        function confirmDelete(message) {
            return confirm(message || 'আপনি কি নিশ্চিত যে আপনি এটি মুছতে চান?');
        }
        
        // Format number as Bangladeshi currency
        function formatMoney(amount) {
            return parseFloat(amount).toLocaleString('bn-BD', {
                style: 'currency',
                currency: 'BDT',
                minimumFractionDigits: 2
            });
        }
    </script>
</body>
</html>
