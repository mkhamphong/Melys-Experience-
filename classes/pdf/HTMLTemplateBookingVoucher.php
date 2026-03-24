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
 * @author    PrestaShop SA <contact@prestashop.com>
 * @copyright 2007-2017 PrestaShop SA
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * International Registered Trademark & Property of PrestaShop SA
 */

/**
 * @since 1.5
 */
class HTMLTemplateBookingVoucherCore extends HTMLTemplate
{
    public $order;
    public $available_in_your_account = false;

    public function __construct(Order $order, $smarty)
    {
        $this->order = $order;
        $this->smarty = $smarty;
        $this->date = Tools::displayDate(date('Y-m-d'));
        $this->title = sprintf(self::l('Booking Voucher - %s'), $this->order->reference);
        $this->shop = new Shop((int)$this->order->id_shop);
    }

    public function getHeader()
    {
        $this->assignCommonHeaderData();
        $this->smarty->assign(array(
            'header' => self::l('Booking Voucher')
        ));

        return $this->smarty->fetch($this->getTemplate('header'));
    }

    public function getContent()
    {
        $bookings = $this->getBookings();
        $orderState = $this->getOrderStateData();
        $property = $this->getPropertyDetails($bookings);
        $roomAndServiceData = $this->getRoomAndServiceData($bookings);
        $totals = $this->getTotalsData($bookings, $roomAndServiceData);
        $payment = $this->getPaymentData($orderState, $totals);
        $bookingInfo = $this->getBookingInfo($roomAndServiceData);

        $data = array(
            'order' => $this->order,
            'booking_voucher' => array(
                'order_reference' => $this->order->reference,
                'status' => $orderState['name'],
                'header_title' => self::l('Booking Confirmed'),
                'booking_date' => Tools::displayDate($this->order->date_add, null, false),
                'issue_date' => Tools::displayDate(date('Y-m-d'), null, false),
                'guest' => $this->getGuestDetails($roomAndServiceData['total_guests']),
                'property' => $property,
                'booking_info' => $bookingInfo,
                'room_details' => $roomAndServiceData['rooms'],
                'services_details' => $roomAndServiceData['service_rows'],
                'services_by_room' => $roomAndServiceData['services_by_room'],
                'price_breakdown' => $roomAndServiceData['price_breakdown'],
                'totals' => $totals,
                'payment' => $payment,
                'policies' => $this->getPolicyData($property, $totals),
            ),
        );

        if (Tools::getValue('debug')) {
            die(json_encode($data));
        }

        $this->smarty->assign($data);

        return $this->smarty->fetch($this->getTemplate('booking-voucher'));
    }

    protected function getBookings()
    {
        $objHotelBookingDetail = new HotelBookingDetail();
        $bookings = $objHotelBookingDetail->getBookingDataByOrderId((int)$this->order->id);

        if (!is_array($bookings)) {
            $bookings = array();
        }

        return $bookings;
    }

    protected function getOrderStateData()
    {
        $orderState = $this->order->getCurrentStateFull((int)$this->order->id_lang);

        if (!is_array($orderState)) {
            $orderState = array(
                'name' => self::l('Confirmed')
            );
        } elseif (empty($orderState['name'])) {
            $orderState['name'] = self::l('Confirmed');
        }

        return $orderState;
    }

    protected function getPropertyDetails($bookings)
    {
        $property = array(
            'logo_path' => $this->getLogo(),
            'name' => Configuration::get('PS_SHOP_NAME', null, null, (int)$this->order->id_shop),
            'address' => '',
            'phone' => Configuration::get('PS_SHOP_PHONE', null, null, (int)$this->order->id_shop),
            'email' => Configuration::get('PS_SHOP_EMAIL', null, null, (int)$this->order->id_shop),
            'website' => Tools::getShopDomainSsl(true, true).__PS_BASE_URI__,
            'check_in_time' => '',
            'check_out_time' => '',
            'payment_policy' => '',
            'cancellation_policy' => '',
        );

        if (!empty($bookings)) {
            $firstBooking = reset($bookings);
            if (!empty($firstBooking['id_hotel'])) {
                $objHotel = new HotelBranchInformation((int)$firstBooking['id_hotel'], (int)$this->order->id_lang);
                if (Validate::isLoadedObject($objHotel)) {
                    $idHotel = (int)$objHotel->id;
                    $property['name'] = $objHotel->hotel_name ? $objHotel->hotel_name : $property['name'];
                    $property['phone'] = $objHotel->phone ? $objHotel->phone : $property['phone'];
                    $property['email'] = $objHotel->email ? $objHotel->email : $property['email'];
                    $property['check_in_time'] = $this->formatTime($objHotel->check_in);
                    $property['check_out_time'] = $this->formatTime($objHotel->check_out);
                    $property['payment_policy'] = $this->sanitizePolicyText($objHotel->policies);
                    $property['cancellation_policy'] = $this->getFormattedCancellationPolicy($idHotel);

                    if ($idHotelAddress = $objHotel->getHotelIdAddress()) {
                        $objHotelAddress = new Address((int)$idHotelAddress);
                        if (Validate::isLoadedObject($objHotelAddress)) {
                            $addressRules = array(
                                'avoid' => array('lastname')
                            );
                            $objHotelAddress->firstname = $property['name'];
                            $property['address'] = AddressFormat::generateAddress($objHotelAddress, $addressRules, '<br />', ' ');
                        }
                    }
                }
            }
        }

        if (!$property['address']) {
            $shopAddress = $this->shop->getAddress();
            if ($shopAddress instanceof Address) {
                $property['address'] = AddressFormat::generateAddress($shopAddress, array(), '<br />', ' ');
            }
        }

        return $property;
    }

    protected function getGuestDetails($totalGuests)
    {
        $guest = array(
            'name' => '',
            'email' => '',
            'phone' => '',
            'address' => '',
            'total_guests' => (int)$totalGuests,
        );

        $customer = new Customer((int)$this->order->id_customer);
        if (Validate::isLoadedObject($customer)) {
            $guest['name'] = trim($customer->firstname.' '.$customer->lastname);
            $guest['email'] = $customer->email;
        }

        $addressId = (int)$this->order->id_address_invoice;
        if (!$addressId) {
            $addressId = (int)$this->order->id_address_delivery;
        }

        if ($addressId) {
            $address = new Address($addressId);
            if (Validate::isLoadedObject($address)) {
                $guest['phone'] = $address->phone_mobile ? $address->phone_mobile : $address->phone;
                $guest['address'] = AddressFormat::generateAddress($address, array(), '<br />', ' ');
            }
        }

        return $guest;
    }

    protected function getBookingInfo($roomAndServiceData)
    {
        return array(
            'reference' => $this->order->reference,
            'booking_date' => Tools::displayDate($this->order->date_add, null, false),
            'issue_date' => Tools::displayDate(date('Y-m-d'), null, false),
            'total_rooms' => (int)$roomAndServiceData['total_rooms'],
            'total_room_nights' => (int)$roomAndServiceData['total_room_nights'],
        );
    }

    protected function getRoomAndServiceData($bookings)
    {
        $rooms = array();
        $serviceRows = array();
        $servicesByRoom = array();
        $priceBreakdown = array();
        $totalRoomNights = 0;
        $totalGuests = 0;

        foreach ($bookings as $booking) {
            $nights = (int)HotelHelper::getNumberOfDays($booking['date_from'], $booking['date_to']);
            if ($nights <= 0) {
                $nights = 1;
            }

            $roomReference = $this->getRoomReference($booking);
            $adults = (int)$booking['adults'];
            $children = (int)$booking['children'];
            $totalGuests += $adults + $children;
            $totalRoomNights += $nights;

            $roomTotalTaxExcl = (float)$booking['total_price_tax_excl'];
            $unitPriceTaxExcl = $nights ? Tools::ps_round(
                $roomTotalTaxExcl / $nights,
                _PS_PRICE_COMPUTE_PRECISION_,
                $this->order->round_mode
            ) : 0;

            $serviceData = $this->getRoomServiceData($booking, $roomReference);
            $servicesByRoom[$roomReference] = $serviceData['services'];
            $serviceRows = array_merge($serviceRows, $serviceData['rows']);

            $roomRow = array(
                'room_ref' => $roomReference,
                'room_num' => isset($booking['room_num']) ? $booking['room_num'] : '',
                'room_type_name' => isset($booking['room_type_name']) ? $booking['room_type_name'] : '',
                'check_in_date' => $this->formatDisplayDate($booking['date_from']),
                'check_out_date' => $this->formatDisplayDate($booking['date_to']),
                'nights' => $nights,
                'adults' => $adults,
                'children' => $children,
                'unit_price_tax_excl' => $unitPriceTaxExcl,
                'total_price_tax_excl' => $roomTotalTaxExcl,
            );

            $rooms[] = $roomRow;

            $priceBreakdown[] = array(
                'room_ref' => $roomReference,
                'room_type_name' => $roomRow['room_type_name'],
                'nights' => $nights,
                'unit_price_tax_excl' => $unitPriceTaxExcl,
                'room_total_tax_excl' => $roomTotalTaxExcl,
                'services_total_tax_excl' => $serviceData['total_price_tax_excl'],
                'subtotal_tax_excl' => $roomTotalTaxExcl + $serviceData['total_price_tax_excl'],
            );
        }

        return array(
            'rooms' => $rooms,
            'service_rows' => $serviceRows,
            'services_by_room' => $servicesByRoom,
            'price_breakdown' => $priceBreakdown,
            'total_rooms' => count($rooms),
            'total_room_nights' => $totalRoomNights,
            'total_guests' => $totalGuests,
        );
    }

    protected function getRoomServiceData($booking, $roomReference)
    {
        $rows = array();
        $services = array();
        $totalPriceTaxExcl = 0;

        $objBookingDemand = new HotelBookingDemands();
        $extraDemands = $objBookingDemand->getRoomTypeBookingExtraDemands(
            (int)$this->order->id,
            0,
            0,
            0,
            0,
            0,
            0,
            0,
            (int)$booking['id'],
            (int)$booking['id_order_detail']
        );

        if (is_array($extraDemands)) {
            foreach ($extraDemands as $demand) {
                $services[] = array(
                    'room_ref' => $roomReference,
                    'check_in_out' => $this->formatDisplayDate($booking['date_from']).' - '.$this->formatDisplayDate($booking['date_to']),
                    'name' => $demand['name'],
                    'quantity' => 1,
                    'total_price_tax_excl' => (float)$demand['total_price_tax_excl'],
                );
                $rows[] = array(
                    'room_ref' => $roomReference,
                    'check_in_date' => $this->formatDisplayDate($booking['date_from']),
                    'check_out_date' => $this->formatDisplayDate($booking['date_to']),
                    'name' => $demand['name'],
                    'quantity' => 1,
                );
                $totalPriceTaxExcl += (float)$demand['total_price_tax_excl'];
            }
        }

        $objServiceProductOrderDetail = new ServiceProductOrderDetail();
        $additionalServices = $objServiceProductOrderDetail->getRoomTypeServiceProducts(
            (int)$this->order->id,
            0,
            0,
            0,
            0,
            0,
            0,
            0,
            false,
            null,
            null,
            (int)$booking['id_order_detail'],
            (int)$booking['id']
        );

        if (isset($additionalServices[(int)$booking['id']]['additional_services'])) {
            foreach ($additionalServices[(int)$booking['id']]['additional_services'] as $service) {
                $services[] = array(
                    'room_ref' => $roomReference,
                    'check_in_out' => $this->formatDisplayDate($booking['date_from']).' - '.$this->formatDisplayDate($booking['date_to']),
                    'name' => $service['name'],
                    'quantity' => (int)$service['quantity'],
                    'total_price_tax_excl' => (float)$service['total_price_tax_excl'],
                );
                $rows[] = array(
                    'room_ref' => $roomReference,
                    'check_in_date' => $this->formatDisplayDate($booking['date_from']),
                    'check_out_date' => $this->formatDisplayDate($booking['date_to']),
                    'name' => $service['name'],
                    'quantity' => (int)$service['quantity'],
                );
                $totalPriceTaxExcl += (float)$service['total_price_tax_excl'];
            }
        }

        return array(
            'services' => $services,
            'rows' => $rows,
            'total_price_tax_excl' => $totalPriceTaxExcl,
        );
    }

    protected function getTotalsData($bookings, $roomAndServiceData)
    {
        $totalDemandsPriceTE = 0;
        $objBookingDemand = new HotelBookingDemands();
        $totalDemandsPriceTE = (float)$objBookingDemand->getRoomTypeBookingExtraDemands(
            (int)$this->order->id,
            0,
            0,
            0,
            0,
            1,
            1,
            0
        );

        $idsOrderDetail = $this->getOrderDetailIds();

        $roomsCost = 0;
        $servicesCost = 0;
        $convenienceFee = 0;

        if (!empty($idsOrderDetail)) {
            $roomsCost = (float)$this->order->getTotalProductsWithoutTaxes(
                false,
                true,
                null,
                null,
                null,
                $idsOrderDetail
            ) + (float)$this->order->getTotalProductsWithoutTaxes(
                false,
                false,
                Product::SELLING_PREFERENCE_WITH_ROOM_TYPE,
                1,
                Product::PRICE_ADDITION_TYPE_WITH_ROOM,
                $idsOrderDetail
            );

            $servicesCost = (float)$this->order->getTotalProductsWithoutTaxes(
                false,
                false,
                Product::SELLING_PREFERENCE_WITH_ROOM_TYPE,
                0,
                null,
                $idsOrderDetail
            ) + $totalDemandsPriceTE + (float)$this->order->getTotalProductsWithoutTaxes(
                false,
                false,
                Product::SELLING_PREFERENCE_STANDALONE,
                false,
                false,
                $idsOrderDetail
            ) + (float)$this->order->getTotalProductsWithoutTaxes(
                false,
                false,
                Product::SELLING_PREFERENCE_HOTEL_STANDALONE,
                false,
                false,
                $idsOrderDetail
            );

            $convenienceFee = (float)$this->order->getTotalProductsWithoutTaxes(
                false,
                false,
                Product::SELLING_PREFERENCE_WITH_ROOM_TYPE,
                1,
                Product::PRICE_ADDITION_TYPE_INDEPENDENT,
                $idsOrderDetail
            );
        }

        $totalPaidTaxExcl = (float)$this->order->total_paid_tax_excl;
        $grandTotal = (float)$this->order->total_paid_tax_incl;
        $totalTaxes = $grandTotal - $totalPaidTaxExcl;
        if ($totalTaxes < 0) {
            $totalTaxes = 0;
        }

        $totalPaid = (float)$this->order->getTotalPaid();
        $amountDue = $grandTotal - $totalPaid;
        if ($amountDue < 0) {
            $amountDue = 0;
        }

        return array(
            'total_rooms' => (int)$roomAndServiceData['total_rooms'],
            'total_room_nights' => (int)$roomAndServiceData['total_room_nights'],
            'total_guests' => (int)$roomAndServiceData['total_guests'],
            'total_products_te' => $roomsCost,
            'rooms_cost' => $roomsCost,
            'extra_services_cost' => $servicesCost,
            'convenience_fee' => $convenienceFee,
            'total_paid_tax_excl' => $totalPaidTaxExcl,
            'total_rooms_tax' => $totalTaxes,
            'extra_services_tax' => 0,
            'total_taxes' => $totalTaxes,
            'grand_total' => $grandTotal,
            'total_paid' => $totalPaid,
            'amount_due' => Tools::ps_round($amountDue, _PS_PRICE_COMPUTE_PRECISION_, $this->order->round_mode),
        );
    }

    protected function getPaymentData($orderState, $totals)
    {
        return array(
            'method' => $this->order->payment,
            'status' => isset($orderState['name']) ? $orderState['name'] : self::l('Pending'),
            'is_advance_payment' => (int)$this->order->is_advance_payment,
            'total_paid' => (float)$totals['total_paid'],
            'amount_due' => (float)$totals['amount_due'],
        );
    }

    protected function getPolicyData($property, $totals)
    {
        return array(
            'check_in_time' => $property['check_in_time'],
            'check_out_time' => $property['check_out_time'],
            'payment_policy' => $property['payment_policy'] ? $property['payment_policy'] : self::l('Please contact the property for policy details.'),
            'cancellation_policy' => $property['cancellation_policy'] ? $property['cancellation_policy'] : self::l('Please contact the property for cancellation policy details.'),
            'contact_phone' => $property['phone'],
            'contact_email' => $property['email'],
            'website' => $property['website'],
        );
    }

    protected function getOrderDetailIds()
    {
        $idsOrderDetail = array();
        $orderDetails = OrderDetail::getList((int)$this->order->id);

        if (is_array($orderDetails)) {
            $idsOrderDetail = array_unique(array_map('intval', array_column($orderDetails, 'id_order_detail')));
        }

        return $idsOrderDetail;
    }

    protected function getRoomReference($booking)
    {
        if (!empty($booking['room_num'])) {
            return $booking['room_num'];
        }

        return 'BK-'.(int)$booking['id'];
    }

    protected function formatDisplayDate($date)
    {
        if (!$date || $date == '0000-00-00 00:00:00') {
            return '--';
        }

        return Tools::displayDate($date, null, false);
    }

    protected function formatTime($time)
    {
        if (!$time) {
            return '--';
        }

        return $time;
    }

    protected function sanitizePolicyText($policyText)
    {
        if (!$policyText) {
            return '';
        }

        $policyText = html_entity_decode($policyText, ENT_QUOTES, 'UTF-8');
        $policyText = preg_replace('/<br\\s*\\/?>/i', "\n", $policyText);
        $policyText = strip_tags($policyText);
        $policyText = preg_replace("/[\r\n]+/", "\n", $policyText);

        return nl2br(trim($policyText));
    }

    protected function getFormattedCancellationPolicy($idHotel)
    {
        if (!(int)$idHotel) {
            return self::l('No specific cancellation policy defined.');
        }

        $objBranchRefundRules = new HotelBranchRefundRules();
        $refundRules = $objBranchRefundRules->getHotelRefundRules((int)$idHotel, 0, 1, (int)$this->order->id_lang, 1);

        if (!is_array($refundRules) || empty($refundRules)) {
            return self::l('No specific cancellation policy defined.');
        }

        $policyBlocks = array();
        foreach ($refundRules as $rule) {
            $ruleName = isset($rule['name']) ? trim(strip_tags($rule['name'])) : '';
            $ruleDescription = isset($rule['description']) ? trim($rule['description']) : '';

            if ($ruleName === '' && $ruleDescription === '') {
                continue;
            }

            $block = '';
            if ($ruleName !== '') {
                $block .= '<strong>'.Tools::safeOutput($ruleName).'</strong>';
            }
            if ($ruleDescription !== '') {
                if ($block !== '') {
                    $block .= ': ';
                }
                $block .= $ruleDescription;
            }

            $policyBlocks[] = $block;
        }

        if (empty($policyBlocks)) {
            return self::l('No specific cancellation policy defined.');
        }

        return implode('<br /><br />', $policyBlocks);
    }

    public function getBulkFilename()
    {
        return self::l('BookingVouchers').'.pdf';
    }

    public function getFilename()
    {
        return sprintf(self::l('BOOKING VOUCHER - Refrence No. #%s.pdf'), $this->order->reference);
    }
}
