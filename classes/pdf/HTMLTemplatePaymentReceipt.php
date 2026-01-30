<?php
/**
 * 2007-2017 PrestaShop
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to http://www.prestashop.com for more information.
 *
 *  @author    PrestaShop SA <contact@prestashop.com>
 *  @copyright 2007-2017 PrestaShop SA
 *  @license   http://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0)
 *  International Registered Trademark & Property of PrestaShop SA
 */

/**
 * @since 1.5
 */
class HTMLTemplatePaymentReceiptCore extends HTMLTemplate
{
    public $order;

    /**
     * @param order $order_invoice
     * @param $smarty
     * @throws PrestaShopException
     */
    public function __construct(Order $order, $smarty, $bulk_mode = false)
    {
        $this->order = $order;
        $this->smarty = $smarty;

        // header informations
        $this->date = Tools::displayDate($this->order->date_add);
        $prefix = Configuration::get('PS_PAYMENT_RECEIPTS_PREFIX', Context::getContext()->language->id);
        $this->title = sprintf(HTMLTemplatePaymentReceipt::l('%1$s%2$06d'), $prefix, (int)$this->order->id);
        $this->shop = new Shop((int)$this->order->id_shop);

    }

    /**
     * Returns the template's HTML header
     *
     * @return string HTML header
     */
    public function getHeader()
    {
        $this->assignCommonHeaderData();
        $this->smarty->assign(array(
            'header' => HTMLTemplatePaymentReceipt::l('Receipt'),
        ));

        return $this->smarty->fetch($this->getTemplate('header'));
    }


    public function getContent()
    {   
        $delivery_address = $invoice_address = new Address((int)$this->order->id_address_invoice);
        $formatted_invoice_address = AddressFormat::generateAddress($invoice_address, array(), '<br />', ' ');
        $formatted_delivery_address = '';

        if ($this->order->id_address_delivery != $this->order->id_address_invoice) {
            $delivery_address = new Address((int)$this->order->id_address_delivery);
            $formatted_delivery_address = AddressFormat::generateAddress($delivery_address, array(), '<br />', ' ');
        }
        $customer = new Customer((int)$this->order->id_customer);
        $paymentList = $this->order->getOrderPaymentsDetail();
        $this->smarty->assign(array(
            'order' => $this->order,
            'order_slip' => $this->order_slip,
            'paymentList' => $paymentList,
            'delivery_address' => $formatted_delivery_address,
            'invoice_address' => $formatted_invoice_address,
            'addresses' => array('invoice' => $invoice_address, 'delivery' => $delivery_address),
            'customer' => $customer
        ));
        $tpls = array(
            'style_tab' => $this->smarty->fetch($this->getTemplate('invoice.style-tab')),
            'addresses_tab' => $this->smarty->fetch($this->getTemplate('invoice.addresses-tab')),
            'summary_tab' => $this->smarty->fetch($this->getTemplate('order-slip.summary-tab')),
        );
        $this->smarty->assign($tpls);
        return $this->smarty->fetch($this->getTemplate('payment-receipt'));
    }

    public function getFilename()
    {
        return 'payment-receipt-'.sprintf('%06d', $this->order->id).'.pdf';
    }  

    public function getBulkFilename()
    {
        return 'payment-receipts.pdf';
    }
}