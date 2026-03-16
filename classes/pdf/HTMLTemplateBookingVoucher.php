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
    /** @var Order */
    public $order;
    public $available_in_your_account = false;

    /**
     * @param Order $order
     * @param Smarty $smarty
     *
     * @throws PrestaShopException
     */
    public function __construct(Order $order, $smarty)
    {
        $this->order = $order;
        $this->smarty = $smarty;
        $this->date = Tools::displayDate($order->date_add);
        $this->title = sprintf(self::l('Booking voucher - %s'), $order->reference);
        $this->shop = new Shop((int)$this->order->id_shop);
    }

    /**
     * @return string
     */
    public function getHeader()
    {
        $this->assignCommonHeaderData();
        $this->smarty->assign(array('header' => self::l('Booking voucher')));

        return $this->smarty->fetch($this->getTemplate('header'));
    }

    /**
     * @return string
     */
    public function getContent()
    {
        $objHotelBookingDetail = new HotelBookingDetail();
        $bookings = $objHotelBookingDetail->getBookingDataByOrderId((int)$this->order->id);
        if (!is_array($bookings)) {
            $bookings = array();
        }

        $this->smarty->assign(array(
            'booking_voucher' => array(
                'order_reference' => $this->order->reference,
                'order_date' => Tools::displayDate($this->order->date_add),
                'status' => $this->getOrderStatusLabel(),
                'guest' => $this->getGuestDetails(),
                'hotels' => $this->formatHotels($bookings),
            ),
        ));

        return $this->smarty->fetch($this->getTemplate('booking-voucher'));
    }

    /**
     * @return string
     */
    public function getBulkFilename()
    {
        return 'booking-vouchers.pdf';
    }

    /**
     * @return string
     */
    public function getFilename()
    {
        return 'booking-voucher-'.$this->order->reference.'.pdf';
    }

    /**
     * @return string
     */
    protected function getOrderStatusLabel()
    {
        $orderState = new OrderState((int)$this->order->current_state, (int)$this->order->id_lang);
        if (Validate::isLoadedObject($orderState) && !empty($orderState->name)) {
            return $orderState->name;
        }

        return self::l('Confirmed');
    }

    /**
     * @return array
     */
    protected function getGuestDetails()
    {
        $address = new Address((int)$this->order->id_address_delivery);
        if (!Validate::isLoadedObject($address)) {
            $address = new Address((int)$this->order->id_address_invoice);
        }

        $customer = new Customer((int)$this->order->id_customer);
        $guestName = trim($address->firstname.' '.$address->lastname);
        if ($guestName === '') {
            $guestName = trim($customer->firstname.' '.$customer->lastname);
        }

        return array(
            'name' => $guestName,
            'email' => Validate::isLoadedObject($customer) ? $customer->email : '',
            'phone' => $this->getGuestPhone($address),
            'address' => Validate::isLoadedObject($address)
                ? AddressFormat::generateAddress($address, array(), ', ', ' ')
                : '',
        );
    }

    /**
     * @param Address $address
     *
     * @return string
     */
    protected function getGuestPhone(Address $address)
    {
        if (!Validate::isLoadedObject($address)) {
            return '';
        }

        if (!empty($address->phone_mobile)) {
            return $address->phone_mobile;
        }

        return !empty($address->phone) ? $address->phone : '';
    }

    /**
     * @param array $bookings
     *
     * @return array
     */
    protected function formatHotels($bookings)
    {
        $hotels = array();
        foreach ($bookings as $booking) {
            $idHotel = (int)$booking['id_hotel'];
            if (!isset($hotels[$idHotel])) {
                $hotels[$idHotel] = array(
                    'name' => $booking['hotel_name'],
                    'address' => $this->formatHotelAddress($booking),
                    'email' => $booking['email'],
                    'phone' => $booking['phone'],
                    'check_in_time' => $this->formatTimeLabel($booking['check_in_time']),
                    'check_out_time' => $this->formatTimeLabel($booking['check_out_time']),
                    'rooms' => array(),
                );
            }

            $hotels[$idHotel]['rooms'][] = $this->formatRoom($booking);
        }

        return array_values($hotels);
    }

    /**
     * @param array $booking
     *
     * @return string
     */
    protected function formatHotelAddress($booking)
    {
        $parts = array_filter(array(
            $booking['city'],
            $booking['state'],
            $booking['country'],
            $booking['zipcode'],
        ));

        return implode(', ', $parts);
    }

    /**
     * @param array $booking
     *
     * @return array
     */
    protected function formatRoom($booking)
    {
        $objBookingDemand = new HotelBookingDemands();
        $objServiceProductOrderDetail = new ServiceProductOrderDetail();

        $extraDemands = $objBookingDemand->getRoomTypeBookingExtraDemands(
            (int)$this->order->id,
            0,
            0,
            0,
            0,
            1,
            0,
            1,
            (int)$booking['id']
        );
        $additionalServices = $objServiceProductOrderDetail->getRoomTypeServiceProducts(
            (int)$this->order->id,
            0,
            0,
            0,
            0,
            0,
            0,
            0,
            null,
            null,
            null,
            0,
            (int)$booking['id']
        );

        return array(
            'room_type_name' => $booking['room_type_name'],
            'room_num' => $booking['room_num'],
            'check_in_date' => Tools::displayDate($booking['date_from']),
            'check_out_date' => Tools::displayDate($booking['date_to']),
            'occupancy' => $this->formatOccupancy($booking),
            'child_ages' => $this->formatChildAges($booking['child_ages']),
            'extra_demands' => $this->formatExtraDemands($extraDemands),
            'additional_services' => $this->formatAdditionalServices($additionalServices, (int)$booking['id']),
        );
    }

    /**
     * @param array $booking
     *
     * @return string
     */
    protected function formatOccupancy($booking)
    {
        $occupancy = array();
        $occupancy[] = sprintf(self::l('%d Adult(s)'), (int)$booking['adults']);

        if ((int)$booking['children'] > 0) {
            $occupancy[] = sprintf(self::l('%d Child(ren)'), (int)$booking['children']);
        }

        return implode(', ', $occupancy);
    }

    /**
     * @param string $childAges
     *
     * @return string
     */
    protected function formatChildAges($childAges)
    {
        if (empty($childAges)) {
            return '';
        }

        $decodedChildAges = json_decode($childAges, true);
        if (!is_array($decodedChildAges) || empty($decodedChildAges)) {
            return '';
        }

        return implode(', ', array_map('intval', $decodedChildAges));
    }

    /**
     * @param string $time
     *
     * @return string
     */
    protected function formatTimeLabel($time)
    {
        if (empty($time)) {
            return '--';
        }

        return date('h:i A', strtotime($time));
    }

    /**
     * @param array|false $extraDemands
     *
     * @return array
     */
    protected function formatExtraDemands($extraDemands)
    {
        $formattedDemands = array();
        if (is_array($extraDemands)) {
            foreach ($extraDemands as $roomDemands) {
                if (!empty($roomDemands['extra_demands'])) {
                    foreach ($roomDemands['extra_demands'] as $demand) {
                        $formattedDemands[] = $demand['name'];
                    }
                }
            }
        }

        return $formattedDemands;
    }

    /**
     * @param array|false $additionalServices
     * @param int $idBookingDetail
     *
     * @return array
     */
    protected function formatAdditionalServices($additionalServices, $idBookingDetail)
    {
        $formattedServices = array();
        if (isset($additionalServices[$idBookingDetail]['additional_services'])) {
            foreach ($additionalServices[$idBookingDetail]['additional_services'] as $service) {
                $formattedServices[] = array(
                    'name' => $service['name'],
                    'quantity' => (int)$service['quantity'],
                );
            }
        }

        return $formattedServices;
    }
}
