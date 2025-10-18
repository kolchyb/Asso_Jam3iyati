<!-- Modal للتصدير بصيغة PDF -->
<div class="modal fade" id="pdfExportModal" tabindex="-1" aria-labelledby="pdfExportModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pdfExportModalLabel">تصدير لائحة المراسلات بصيغة PDF</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <form id="exportPdfForm" action="correspondence_list_pdf.php" method="post" target="_blank">
                    <div class="mb-3">
                        <label for="electionPeriod" class="form-label">الفترة الانتدابية:</label>
                        <select class="form-select" id="electionPeriod" name="electionPeriod">
                            <option value="0">جميع الفترات</option>
                            <?php
                            // استعلام للحصول على قائمة الفترات الانتدابية من قاعدة البيانات
                            require_once 'config.php';\n$periodsQuery = "SELECT id, period_display FROM election_periods ORDER BY id DESC";
                            $periodsStmt = $pdo->prepare($periodsQuery);
                            $periodsStmt->execute();
                            
                            while($period = $periodsStmt->fetch(PDO::FETCH_ASSOC)) {
                                echo '<option value="' . $period['id'] . '">' . htmlspecialchars($period['period_display']) . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="startDate" class="form-label">من تاريخ:</label>
                        <input type="date" class="form-control" id="startDate" name="startDate">
                    </div>
                    
                    <div class="mb-3">
                        <label for="endDate" class="form-label">إلى تاريخ:</label>
                        <input type="date" class="form-control" id="endDate" name="endDate">
                    </div>
                    
                    <div class="alert alert-info mb-3">
                        <small><i class="fas fa-info-circle me-1"></i> سيتم عرض أول 30 كلمة فقط من محتوى المراسلة في التقرير.</small>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-file-pdf me-1"></i> تصدير PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // تعيين التاريخ الحالي كقيمة افتراضية لحقل تاريخ الانتهاء
    document.addEventListener('DOMContentLoaded', function() {
        // الحصول على التاريخ الحالي بتنسيق YYYY-MM-DD
        const today = new Date().toISOString().split('T')[0];
        
        // تعيين التاريخ الحالي كقيمة افتراضية لحقل تاريخ الانتهاء
        const endDateInput = document.getElementById('endDate');
        if (endDateInput) {
            endDateInput.value = today;
        }
        
        // الحصول على تاريخ قبل شهر واحد
        const lastMonth = new Date();
        lastMonth.setMonth(lastMonth.getMonth() - 1);
        const lastMonthFormatted = lastMonth.toISOString().split('T')[0];
        
        // تعيين تاريخ قبل شهر كقيمة افتراضية لحقل تاريخ البدء
        const startDateInput = document.getElementById('startDate');
        if (startDateInput) {
            startDateInput.value = lastMonthFormatted;
        }
        
        // التحقق من أن تاريخ البدء لا يتجاوز تاريخ الانتهاء
        startDateInput.addEventListener('change', function() {
            if (startDateInput.value > endDateInput.value) {
                endDateInput.value = startDateInput.value;
            }
        });
        
        // التحقق من أن تاريخ الانتهاء لا يقل عن تاريخ البدء
        endDateInput.addEventListener('change', function() {
            if (endDateInput.value < startDateInput.value) {
                startDateInput.value = endDateInput.value;
            }
        });
    });
</script> 