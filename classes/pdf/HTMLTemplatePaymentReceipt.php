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

     public function getFooter()
    {
        $shop_address = $this->getShopAddress();

        $id_shop = (int)$this->shop->id;

        $this->smarty->assign(array(
           // 'available_in_your_account' => $this->available_in_your_account,
            'shop_address' => $shop_address,
            'shop_fax' => Configuration::get('PS_SHOP_FAX', null, null, $id_shop),
            'shop_phone' => Configuration::get('PS_SHOP_PHONE', null, null, $id_shop),
            'shop_email' => Configuration::get('PS_SHOP_EMAIL', null, null, $id_shop),
            'free_text' => Configuration::get('PS_PAYMENT_RECEIPTS_FREE_TEXT', (int)Context::getContext()->language->id, null, $id_shop)
        ));

        return $this->smarty->fetch($this->getTemplate('footer'));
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
        
        $formattedHotelAddress = '';
        if (Module::isInstalled('hotelreservationsystem')) {
            if ($idHotel = HotelBookingDetail::getIdHotelByIdOrder($this->order->id)) {
                $objHotelBranchInfo = new HotelBranchInformation((int) $idHotel, Context::getContext()->language->id);
                $invoiceAddressPatternRules['avoid'][] = 'lastname';
                if ($idHotelAddress = $objHotelBranchInfo->getHotelIdAddress()) {
                    $objHotelAddress = new Address((int) $idHotelAddress);
                    $objHotelAddress->firstname = $objHotelBranchInfo->hotel_name;
                    $formattedHotelAddress = AddressFormat::generateAddress($objHotelAddress, $invoiceAddressPatternRules, '<br />', ' ');
                }
            }
        }
        $id_order_payment = (int) Tools::getValue('id_order_payment');
        $customer = new Customer((int)$this->order->id_customer);
        $paymentList = $this->order->getOrderPayments();
        
        if($id_order_payment){
            $paymentList = array_filter($paymentList, function ($payment) use ($id_order_payment) {
                if ($id_order_payment) {
                    return $payment->id == $id_order_payment;
                }
                return true;
            });
        }
        foreach ($paymentList as &$payment) {
            $payment->payment_type = $this->getPaymentType($payment->payment_type);
        }

        $legal_free_text = Configuration::get('PS_PAYMENT_RECEIPTS_LEGAL_FREE_TEXT', (int)Context::getContext()->language->id, null, (int)$this->order->id_shop);

        $this->smarty->assign(array(
            'order' => $this->order,
            'order_slip' => $this->order_slip,
            'payment_list' => $paymentList,
            'delivery_address' => $formatted_delivery_address,
            'invoice_address' => $formatted_invoice_address,
            'addresses' => array('invoice' => $invoice_address, 'delivery' => $delivery_address),
            'customer' => $customer,
            'hotel_address' => $formattedHotelAddress,
            'legal_free_text' => $legal_free_text,
        ));
        $tpls = array(
            'style_tab' => $this->smarty->fetch($this->getTemplate('receipt.style-tab')),
            'addresses_tab' => $this->smarty->fetch($this->getTemplate('receipt.addresses-tab')),
            'payment_info_tab' => $this->smarty->fetch($this->getTemplate('receipt.payment-info-tab')),
        );
        $this->smarty->assign($tpls);
        $html = $this->smarty->fetch($this->getTemplate('payment-receipt'));
        return($html);
    }

    public function getFilename()
    {
        return 'payment-receipt-'.sprintf('%06d', $this->order->id).'.pdf';
    }  

    public function getBulkFilename()
    {
        return 'payment-receipts.pdf';
    }

    protected function getPaymentType($paymentType = null)
    {
        $paymentTypeName = null;
        switch ($paymentType) {
            case OrderPayment::PAYMENT_TYPE_PAY_AT_HOTEL:
                $paymentTypeName = HTMLTemplatePaymentReceipt::l('Pay at hotel');
                break;
            case OrderPayment::PAYMENT_TYPE_ONLINE:
                $paymentTypeName = HTMLTemplatePaymentReceipt::l('Online');
                break;
            case OrderPayment::PAYMENT_TYPE_REMOTE_PAYMENT:
                $paymentTypeName = HTMLTemplatePaymentReceipt::l('Remote payment');
                break;
            default:
                $paymentTypeName = null;
                break;
        }
        return $paymentTypeName;
    }
}