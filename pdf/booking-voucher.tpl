{*
* 2007-2017 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Academic Free License (AFL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/afl-3.0.php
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
* @author PrestaShop SA <contact@prestashop.com>
* @copyright  2007-2017 PrestaShop SA
* @license    http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
* International Registered Trademark & Property of PrestaShop SA
*}

{assign var=pdf_style_template value=$smarty.const._PS_PDF_DIR_|cat:'invoice.style-tab.tpl'}
{include file=$pdf_style_template}

<table class="bordered-table" width="100%" cellpadding="5" cellspacing="0" nobr="true">
    <thead>
        <tr>
            <th class="header-left small">✓ {l s='BOOKING CONFIRMED' pdf='true'}</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="white">
                <span class="bold">{l s='BOOKING Reference:' pdf='true'}</span> {$booking_voucher.order_reference|escape:'html':'UTF-8'}
            </td>
        </tr>
    </tbody>
</table>

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td height="12"></td>
    </tr>
</table>

<table class="bordered-table" width="100%" cellpadding="5" cellspacing="0" nobr="true">
    <thead>
        <tr>
            <th colspan="2" class="header-left small">{l s='PROPERTY DETAILS' pdf='true'}</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="white center" width="28%">
                {if $booking_voucher.property.logo_path}
                    <img src="{$booking_voucher.property.logo_path}" style="width:120px;" />
                {else}
                    <span class="bold">{$booking_voucher.property.name|escape:'html':'UTF-8'}</span>
                {/if}
            </td>
            <td class="white" width="72%">
                <span class="bold">{$booking_voucher.property.name|escape:'html':'UTF-8'}</span><br />
                {if $booking_voucher.property.address}
                    {$booking_voucher.property.address nofilter}<br />
                {/if}
                {if $booking_voucher.property.phone}
                    <span class="bold">{l s='Phone:' pdf='true'}</span> {$booking_voucher.property.phone|escape:'html':'UTF-8'}<br />
                {/if}
                {if $booking_voucher.property.email}
                    <span class="bold">{l s='Email:' pdf='true'}</span> {$booking_voucher.property.email|escape:'html':'UTF-8'}<br />
                {/if}
                {if $booking_voucher.property.website}
                    <span class="bold">{l s='Website:' pdf='true'}</span> {$booking_voucher.property.website|escape:'html':'UTF-8'}
                {/if}
            </td>
        </tr>
    </tbody>
</table>

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td height="12"></td>
    </tr>
</table>

<table class="bordered-table" width="100%" cellpadding="5" cellspacing="0" nobr="true">
    <thead>
        <tr>
            <th colspan="4" class="header-left small">{l s='BOOKING INFORMATION' pdf='true'}</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="small white"><span class="bold">{l s='Booking Reference' pdf='true'}</span></td>
            <td class="small white">{$booking_voucher.booking_info.reference|escape:'html':'UTF-8'}</td>
            <td class="small white"><span class="bold">{l s='Booking Date' pdf='true'}</span></td>
            <td class="small white">{$booking_voucher.booking_info.booking_date|escape:'html':'UTF-8'}</td>
        </tr>
        <tr>
            <td class="small white"><span class="bold">{l s='Voucher Issue Date' pdf='true'}</span></td>
            <td class="small white">{$booking_voucher.booking_info.issue_date|escape:'html':'UTF-8'}</td>
            <td class="small white"><span class="bold">{l s='Status' pdf='true'}</span></td>
            <td class="small white">{$booking_voucher.status|escape:'html':'UTF-8'}</td>
        </tr>
        <tr>
            <td class="small white"><span class="bold">{l s='Total Rooms' pdf='true'}</span></td>
            <td class="small white">{$booking_voucher.booking_info.total_rooms|intval}</td>
            <td class="small white"><span class="bold">{l s='Total Nights' pdf='true'}</span></td>
            <td class="small white">{$booking_voucher.booking_info.total_room_nights|intval}</td>
        </tr>
    </tbody>
</table>

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td height="12"></td>
    </tr>
</table>

<table class="bordered-table" width="100%" cellpadding="5" cellspacing="0" nobr="true">
    <thead>
        <tr>
            <th colspan="4" class="header-left small">{l s='GUEST INFORMATION' pdf='true'}</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="small white"><span class="bold">{l s='Primary Guest Name' pdf='true'}</span></td>
            <td class="small white">{$booking_voucher.guest.name|escape:'html':'UTF-8'}</td>
            <td class="small white"><span class="bold">{l s='Email' pdf='true'}</span></td>
            <td class="small white">{$booking_voucher.guest.email|escape:'html':'UTF-8'}</td>
        </tr>
        <tr>
            <td class="small white"><span class="bold">{l s='Phone' pdf='true'}</span></td>
            <td class="small white">{$booking_voucher.guest.phone|escape:'html':'UTF-8'}</td>
            <td class="small white"><span class="bold">{l s='Total Guests' pdf='true'}</span></td>
            <td class="small white">{$booking_voucher.guest.total_guests|intval}</td>
        </tr>
        <tr>
            <td class="small white"><span class="bold">{l s='Address' pdf='true'}</span></td>
            <td class="small white" colspan="3">
                {if $booking_voucher.guest.address}
                    {$booking_voucher.guest.address nofilter}
                {else}
                    --
                {/if}
            </td>
        </tr>
    </tbody>
</table>
<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td height="12"></td>
        <td height="12"></td>
    </tr>
</table>

<table class="bordered-table" width="100%" cellpadding="5" cellspacing="0" nobr="true">
    <thead>
        <tr>
            <th colspan="7" class="header-left small">{l s='ROOM DETAILS' pdf='true'}</th>
        </tr>
        <tr>
            <th class="header-left small">{l s='Room Ref' pdf='true'}</th>
            <th class="header-left small">{l s='Type' pdf='true'}</th>
            <th class="header-left small">{l s='Check-in' pdf='true'}</th>
            <th class="header-left small">{l s='Check-out' pdf='true'}</th>
            <th class="center small">{l s='Nights' pdf='true'}</th>
            <th class="center small">{l s='Adults' pdf='true'}</th>
            <th class="center small">{l s='Children' pdf='true'}</th>
        </tr>
    </thead>
    <tbody>
        {if $booking_voucher.room_details}
            {foreach from=$booking_voucher.room_details item=room}
                {cycle values="color_line_even,color_line_odd" assign=bgcolor_class}
                <tr class="{$bgcolor_class}">
                    <td class="small white">{$room.room_ref|escape:'html':'UTF-8'}</td>
                    <td class="small white">{$room.room_type_name|escape:'html':'UTF-8'}</td>
                    <td class="small white">{$room.check_in_date|escape:'html':'UTF-8'}</td>
                    <td class="small white">{$room.check_out_date|escape:'html':'UTF-8'}</td>
                    <td class="center small white">{$room.nights|intval}</td>
                    <td class="center small white">{$room.adults|intval}</td>
                    <td class="center small white">{$room.children|intval}</td>
                </tr>
            {/foreach}
        {else}
            <tr>
                <td class="white" colspan="7">{l s='No room details available.' pdf='true'}</td>
            </tr>
        {/if}
    </tbody>
</table>

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td height="12"></td>
    </tr>
</table>

<table class="bordered-table" width="100%" cellpadding="5" cellspacing="0" nobr="true">
    <thead>
        <tr>
            <th colspan="4" class="header-left small">{l s='SERVICES DETAILS' pdf='true'}</th>
        </tr>
        <tr>
            <th class="header-left small">{l s='Room Ref' pdf='true'}</th>
            <th class="header-left small">{l s='Check-in / Check-out' pdf='true'}</th>
            <th class="header-left small">{l s='Service Name' pdf='true'}</th>
            <th class="center small">{l s='Qty' pdf='true'}</th>
        </tr>
    </thead>
    <tbody>
        {if $booking_voucher.services_details}
            {foreach from=$booking_voucher.services_details item=service}
                {cycle values="color_line_even,color_line_odd" assign=bgcolor_class}
                <tr class="{$bgcolor_class}">
                    <td class="small white">{$service.room_ref|escape:'html':'UTF-8'}</td>
                    <td class="small white">{$service.check_in_date|escape:'html':'UTF-8'} - {$service.check_out_date|escape:'html':'UTF-8'}</td>
                    <td class="small white">{$service.name|escape:'html':'UTF-8'}</td>
                    <td class="center small white">{$service.quantity|intval}</td>
                </tr>
            {/foreach}
        {else}
            <tr>
                <td class="white" colspan="4">{l s='No extra services added to this booking.' pdf='true'}</td>
                <td class="white" colspan="4">{l s='No extra services added to this booking.' pdf='true'}</td>
            </tr>
        {/if}
    </tbody>
</table>

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td height="12"></td>
    </tr>
</table>
<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td height="12"></td>
    </tr>
</table>

<table class="bordered-table" width="100%" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th colspan="8" class="header-left small">{l s='PRICE BREAKDOWN' pdf='true'}</th>
        </tr>
        <tr>
            <th class="header-left small">{l s='Room Ref' pdf='true'}</th>
            <th class="header-left small">{l s='Type' pdf='true'}</th>
            <th class="center small">{l s='Nights' pdf='true'}</th>
            <th class="header-right small">{l s='Rate' pdf='true'}</th>
            <th class="header-right small">{l s='Room Total' pdf='true'}</th>
            <th class="header-right small">{l s='Breakfast' pdf='true'}</th>
            <th class="header-right small">{l s='Services' pdf='true'}</th>
            <th class="header-right small">{l s='Subtotal' pdf='true'}</th>
        </tr>
    </thead>
    <tbody>
        {if $booking_voucher.price_breakdown}
            {foreach from=$booking_voucher.price_breakdown item=price_row}
                {cycle values="color_line_even,color_line_odd" assign=bgcolor_class}
                <tr class="{$bgcolor_class}">
                    <td class="small white">{$price_row.room_ref|escape:'html':'UTF-8'}</td>
                    <td class="small white">{$price_row.room_type_name|escape:'html':'UTF-8'}</td>
                    <td class="center small white">{$price_row.nights|intval}</td>
                    <td class="right small white">{displayPrice currency=$order->id_currency price=$price_row.unit_price_tax_excl}</td>
                    <td class="right small white">{displayPrice currency=$order->id_currency price=$price_row.room_total_tax_excl}</td>
                    <td class="right small white">{displayPrice currency=$order->id_currency price=0}</td>
                    <td class="right small white">{displayPrice currency=$order->id_currency price=$price_row.services_total_tax_excl}</td>
                    <td class="right small white">{displayPrice currency=$order->id_currency price=$price_row.subtotal_tax_excl}</td>
                </tr>
            {/foreach}
        {else}
            <tr>
                <td class="white" colspan="8">{l s='No pricing details available.' pdf='true'}</td>
            </tr>
        {/if}
    </tbody>
</table>

<table class="bordered-table" width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td height="12"></td>
    </tr>
</table>
<table class="bordered-table" width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td height="12"></td>
    </tr>
</table>

<table class="bordered-table" width="100%" cellpadding="5" cellspacing="0" nobr="true">
    <thead>
        <tr>
            <th colspan="2" class="header-left small">{l s='TOTAL AMOUNT' pdf='true'}</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="small white" style="white-space:normal;" width="70%">{l s='Total Rooms Cost (tax excl.):' pdf='true'}</td>
            <td class="right small white" width="30%">{displayPrice currency=$order->id_currency price=$booking_voucher.totals.rooms_cost}</td>
        </tr>
        <tr>
            <td class="small white" style="white-space:normal;" width="70%">{l s='Extra Services Cost (tax excl.):' pdf='true'}</td>
            <td class="right small white" width="30%">{displayPrice currency=$order->id_currency price=$booking_voucher.totals.extra_services_cost}</td>
        </tr>
        <tr>
            <td class="small white" style="white-space:normal;" width="70%">{l s='Convenience Fee (tax excl.):' pdf='true'}</td>
            <td class="right small white" width="30%">{displayPrice currency=$order->id_currency price=$booking_voucher.totals.convenience_fee}</td>
        </tr>
        <tr>
            <td class="small white" style="white-space:normal;" width="70%">{l s='Total (Tax excl.):' pdf='true'}</td>
            <td class="right small white" width="30%">{displayPrice currency=$order->id_currency price=$booking_voucher.totals.total_paid_tax_excl}</td>
        </tr>
        <tr>
            <td class="small white" style="white-space:normal;" width="70%">{l s='Total Rooms Tax:' pdf='true'}</td>
            <td class="right small white" width="30%">{displayPrice currency=$order->id_currency price=$booking_voucher.totals.total_rooms_tax}</td>
        </tr>
        <tr>
            <td class="small white" style="white-space:normal;" width="70%">{l s='Extra Services & Inclusions Tax:' pdf='true'}</td>
            <td class="right small white" width="30%">{displayPrice currency=$order->id_currency price=$booking_voucher.totals.extra_services_tax}</td>
        </tr>
        <tr>
            <td class="small white" style="white-space:normal;" width="70%">{l s='Total Tax:' pdf='true'}</td>
            <td class="right small white" width="30%">{displayPrice currency=$order->id_currency price=$booking_voucher.totals.total_taxes}</td>
        </tr>
        <tr class="bold">
            <td class="small white" style="white-space:normal;" width="70%">{l s='GRAND TOTAL:' pdf='true'}</td>
            <td class="right small white" width="30%">{displayPrice currency=$order->id_currency price=$booking_voucher.totals.grand_total}</td>
        </tr>
        <tr>
            <td class="small white" style="white-space:normal;" width="70%">{l s='Total Paid:' pdf='true'}</td>
            <td class="right small white" width="30%">{displayPrice currency=$order->id_currency price=$booking_voucher.totals.total_paid}</td>
        </tr>
        <tr class="bold">
            <td class="small white" style="white-space:normal;" width="70%">{l s='Amount Due:' pdf='true'}</td>
            <td class="right small white" width="30%">{displayPrice currency=$order->id_currency price=$booking_voucher.totals.amount_due}</td>
        </tr>
    </tbody>
</table>

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td height="12"></td>
    </tr>
</table>

<table class="bordered-table" width="100%" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th colspan="2" class="header-left small">{l s='PAYMENT INFORMATION' pdf='true'}</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="small white" width="25%"><span class="bold">{l s='Payment Method' pdf='true'}</span></td>
            <td class="small white" width="75%">{$booking_voucher.payment.method|escape:'html':'UTF-8'}</td>
        </tr>
        <tr>
            <td class="small white" width="25%"><span class="bold">{l s='Payment Status' pdf='true'}</span></td>
            <td class="small white" width="75%">{$booking_voucher.payment.status|escape:'html':'UTF-8'}</td>
        </tr>
        <tr>
            <td class="small white" colspan="2">
                {hook h='displayPdfVoucherPaymentInfo' order=$order booking_voucher=$booking_voucher}
            </td>
        </tr>
    </tbody>
</table>

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td height="12"></td>
    </tr>
</table>

<table class="bordered-table" width="100%" cellpadding="5" cellspacing="0" nobr="true">
    <thead>
        <tr>
            <th colspan="2" class="header-left small">{l s='CANCELLATION POLICY' pdf='true'}</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="small white" colspan="2">{$booking_voucher.policies.cancellation_policy nofilter}</td>
        </tr>
    </tbody>
</table>

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td height="12"></td>
    </tr>
</table>

<table class="bordered-table" width="100%" cellpadding="5" cellspacing="0" nobr="true">
    <thead>
        <tr>
            <th colspan="2" class="header-left small">{l s='PROPERTY POLICIES' pdf='true'}</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="small white" width="30%"><span class="bold">{l s='Check-in time' pdf='true'}</span></td>
            <td class="small white" width="70%">{$booking_voucher.policies.check_in_time|escape:'html':'UTF-8'}</td>
        </tr>
        <tr>
            <td class="small white" width="30%"><span class="bold">{l s='Check-out time' pdf='true'}</span></td>
            <td class="small white" width="70%">{$booking_voucher.policies.check_out_time|escape:'html':'UTF-8'}</td>
        </tr>
        <tr>
            <td class="small white" width="30%"><span class="bold">{l s='Payment Policy' pdf='true'}</span></td>
            <td class="small white" width="70%">{$booking_voucher.policies.payment_policy}</td>
        </tr>
    </tbody>
</table>

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td height="12"></td>
    </tr>
</table>

<table class="bordered-table" width="100%" cellpadding="5" cellspacing="0" nobr="true">
    <thead>
        <tr>
            <th colspan="2" class="header-left small">{l s='CONTACT INFORMATION' pdf='true'}</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="small white" colspan="2">
                <span class="bold">{l s='For any inquiries or assistance, please contact our reservations team:' pdf='true'}</span><br />
                {if $booking_voucher.policies.contact_phone}
                    <span class="bold">{l s='Phone:' pdf='true'}</span> {$booking_voucher.policies.contact_phone|escape:'html':'UTF-8'}<br />
                {/if}
                {if $booking_voucher.policies.contact_email}
                    <span class="bold">{l s='Email:' pdf='true'}</span> {$booking_voucher.policies.contact_email|escape:'html':'UTF-8'}<br />
                {/if}
            </td>
        </tr>
    </tbody>
</table>
    </tbody>
</table>

{if isset($HOOK_DISPLAY_PDF) && $HOOK_DISPLAY_PDF}
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td height="10"></td>
        </tr>
        <tr>
            <td height="10"></td>
        </tr>
        <tr>
            <td>{$HOOK_DISPLAY_PDF}</td>
        </tr>
    </table>
{/if}
