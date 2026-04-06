<?php
defined('ABSPATH') || die();

require_once WLSM_PLUGIN_DIR_PATH . 'includes/helpers/WLSM_M_Setting.php';

if (isset($from_front)) {
	$print_button_classes = 'button btn-sm btn-success';
} else {
	$print_button_classes = 'btn btn-sm btn-success';
}
?>

<!-- Print expense. -->
<div class="wlsm-container d-flex mb-2">
	<div class="col-md-12 wlsm-text-center">
		<br>
		<button type="button" class="<?php echo esc_attr($print_button_classes); ?>" id="wlsm-print-invoice-btn" data-styles='["<?php echo esc_url(WLSM_PLUGIN_URL . 'assets/css/bootstrap.min.css'); ?>","<?php echo esc_url(WLSM_PLUGIN_URL . 'assets/css/wlsm-school-header.css'); ?>","<?php echo esc_url(WLSM_PLUGIN_URL . 'assets/css/print/wlsm-invoice.css'); ?>"]' data-title="
			<?php
			printf(
				/* translators: 1: expense title, 2: invoice number */
				esc_attr__('Expense - %1$s (%2$s)', 'school-management'),
				esc_attr(WLSM_M_Staff_Accountant::get_invoice_title_text($expense->label)),
				esc_attr($expense->invoice_number)
			);
		?>"><?php esc_html_e('Print Expense', 'school-management'); ?>
		</button>
	</div>
</div>

<!-- Print expense section. -->
<div class="wlsm-container wlsm" id="wlsm-print-invoice">
	<div class="wlsm-print-invoice-container">
		<?php require WLSM_PLUGIN_DIR_PATH . 'admin/inc/school/print/partials/school_header.php'; ?>

		<div class="row">
			<div class="col-md-12">
				<div class="wlsm-h5 wlsm-invoice-heading text-center">
					<?php
					printf(
						wp_kses(
							/* translators: %s: invoice title */
							__('<span class="wlsm-font-bold">Expense Title:</span> %s', 'school-management'),
							array(
								'span' => array('class' => array()),
							)
						),
						esc_html(WLSM_M_Staff_Accountant::get_invoice_title_text($expense->label))
					);
					?>
				</div>
			</div>
		</div>

		<div class="col-md-12">
			<div class="invoice border border-secondary wlsm-print-income-container" style="background: no-repeat center/100%">
				<!-- begin invoice-header -->
				<div class="invoice-header">
					<div class="invoice-from">
						<address class="m-t-5 m-b-5">
							<strong class="text-inverse"><?php esc_html_e('Title', 'school-management'); ?>:</strong><br>
							<strong><?php esc_html_e('Date', 'school-management'); ?>:</strong><br>
							<strong><?php esc_html_e('Invoice Number', 'school-management'); ?>:</strong><br>
							<strong><?php esc_html_e('Note', 'school-management'); ?>:</strong><br>
						</address>
					</div>
					<div class="invoice-to">
						<address class="m-t-5 m-b-5">
							<?php echo esc_html(WLSM_M_Staff_Class::get_name_text($expense->label)); ?><br>
							<?php echo esc_html(WLSM_M_Staff_Class::get_date_text($expense->expense_date)); ?><br>
							<?php echo esc_html(WLSM_M_Staff_Class::get_phone_text($expense->invoice_number)); ?><br>
							<?php echo esc_html(WLSM_M_Staff_Class::get_name_text($expense->note)); ?><br>
						</address>
					</div>
				</div>
				<!-- end invoice-header -->

				<!-- begin invoice-content -->
				<div class="invoice-content">
					<!-- begin invoice-price -->
					<div class="invoice-price" style="background-color: white !important;">
						<div class="invoice-price-left">
							<div class="invoice-price-row">
								<div class="sub-price">
									<span class="text-inverse"><?php esc_html_e('Expense Amount:', 'school-management'); ?></span>
								</div>
							</div>
						</div>
						<div class="invoice-price-right">
							<span class="text-inverse"><strong><?php echo esc_html(WLSM_Config::get_money_text($expense->amount, $school_id)); ?></strong></span>
						</div>
					</div>
					<!-- end invoice-price -->
				</div>
				<!-- end invoice-content -->
			</div>
		</div>
	</div>
</div>
