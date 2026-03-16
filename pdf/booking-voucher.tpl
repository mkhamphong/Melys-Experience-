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

<table id="summary-tab" width="100%" cellpadding="5" cellspacing="0">
    <tr>
        <th class="header small" valign="middle">{l s='Order Reference' pdf='true'}</th>
        <th class="header small" valign="middle">{l s='Booking Date' pdf='true'}</th>
        <th class="header small" valign="middle">{l s='Status' pdf='true'}</th>
    </tr>
    <tr>
        <td class="center small white">{$booking_voucher.order_reference|escape:'html':'UTF-8'}</td>
        <td class="center small white">{$booking_voucher.order_date|escape:'html':'UTF-8'}</td>
        <td class="center small white">
            {if isset($booking_voucher.status) && $booking_voucher.status}
                {$booking_voucher.status|escape:'html':'UTF-8'}
            {else}
                {l s='Confirmed' pdf='true'}
            {/if}
        </td>
    </tr>
</table>

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td height="25">&nbsp;</td>
    </tr>
</table>

<table class="bordered-table" width="100%" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th class="header-left small">{l s='Guest Details' pdf='true'}</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="white">
                <span class="bold">{$booking_voucher.guest.name|escape:'html':'UTF-8'}</span><br />
                {if isset($booking_voucher.guest.email) && $booking_voucher.guest.email}
                    <span class="bold">{l s='Email:' pdf='true'}</span> {$booking_voucher.guest.email|escape:'html':'UTF-8'}<br />
                {/if}
                {if isset($booking_voucher.guest.phone) && $booking_voucher.guest.phone}
                    <span class="bold">{l s='Phone:' pdf='true'}</span> {$booking_voucher.guest.phone|escape:'html':'UTF-8'}<br />
                {/if}
                {if isset($booking_voucher.guest.address) && $booking_voucher.guest.address}
                    <span class="bold">{l s='Address:' pdf='true'}</span> {$booking_voucher.guest.address|escape:'html':'UTF-8'}
                {else}
                    --
                {/if}
            </td>
        </tr>
    </tbody>
</table>

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td height="25">&nbsp;</td>
    </tr>
</table>

{foreach from=$booking_voucher.hotels item=hotel}
    <table class="bordered-table" width="100%" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th colspan="4" class="header-left small">{l s='Hotel Details' pdf='true'}</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="small white"><span class="bold">{l s='Hotel' pdf='true'}</span></td>
                <td class="small white">{$hotel.name|escape:'html':'UTF-8'}</td>
                <td class="small white"><span class="bold">{l s='Phone' pdf='true'}</span></td>
                <td class="small white">{if $hotel.phone}{$hotel.phone|escape:'html':'UTF-8'}{else}--{/if}</td>
            </tr>
            <tr>
                <td class="small white"><span class="bold">{l s='Address' pdf='true'}</span></td>
                <td class="small white"> {if $hotel.address}{$hotel.address|escape:'html':'UTF-8'}{else}--{/if}</td>
                <td class="small white"><span class="bold">{l s='Email' pdf='true'}</span></td>
                <td class="small white">{if $hotel.email}{$hotel.email|escape:'html':'UTF-8'}{else}--{/if}</td>
            </tr>
            <tr>
                <td class="small white"><span class="bold">{l s='Check-in Time' pdf='true'}</span></td>
                <td class="small white">{$hotel.check_in_time|escape:'html':'UTF-8'}</td>
                <td class="small white"><span class="bold">{l s='Check-out Time' pdf='true'}</span></td>
                <td class="small white">{$hotel.check_out_time|escape:'html':'UTF-8'}</td>
            </tr>
        </tbody>
    </table>

    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td height="10">&nbsp;</td>
        </tr>
    </table>

    <table class="bordered-table" width="100%" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th colspan="7" class="header-left small">{l s='Room Details' pdf='true'}</th>
            </tr>
            <tr>
                <th class="header-left small">{l s='Room Type' pdf='true'}</th>
                <th class="header-left small">{l s='Check-in' pdf='true'}</th>
                <th class="header-left small">{l s='Check-out' pdf='true'}</th>
                <th class="header-left small">{l s='Occupancy' pdf='true'}</th>
                <th class="header-left small">{l s='Room No.' pdf='true'}</th>
                <th class="header-left small">{l s='Extra Demands' pdf='true'}</th>
                <th class="header-left small">{l s='Services' pdf='true'}</th>
            </tr>
        </thead>
        <tbody>
            {foreach from=$hotel.rooms item=room}
                {cycle values=["color_line_even", "color_line_odd"] assign=bgcolor_class}
                <tr class="{$bgcolor_class}">
                    <td class="small white">{$room.room_type_name|escape:'html':'UTF-8'}</td>
                    <td class="center small white">
                        {$room.check_in_date|escape:'html':'UTF-8'}<br />
                    </td>
                    <td class="center small white">
                        {$room.check_out_date|escape:'html':'UTF-8'}
                    </td>
                    <td class="small white">
                        {$room.occupancy|escape:'html':'UTF-8'}
                        {if isset($room.child_ages) && $room.child_ages}
                            <br />
                            <span class="bold">{l s='Ages:' pdf='true'}</span> {$room.child_ages|escape:'html':'UTF-8'}
                        {/if}
                    </td>
                    <td class="center small white">
                        {if isset($room.room_num) && $room.room_num}
                            {$room.room_num|escape:'html':'UTF-8'}
                        {else}
                            --
                        {/if}
                    </td>
                    <td class="small white">
                        {if isset($room.extra_demands) && $room.extra_demands}
                            {foreach from=$room.extra_demands item=demand name=extra_demand_loop}
                                {$demand|escape:'html':'UTF-8'}{if !$smarty.foreach.extra_demand_loop.last}<br />{/if}
                            {/foreach}
                        {else}
                            --
                        {/if}
                    </td>
                    <td class="small white">
                        {if isset($room.additional_services) && $room.additional_services}
                            {foreach from=$room.additional_services item=service name=additional_service_loop}
                                {$service.name|escape:'html':'UTF-8'} x {$service.quantity|intval}{if !$smarty.foreach.additional_service_loop.last}<br />{/if}
                            {/foreach}
                        {else}
                            --
                        {/if}
                    </td>
                </tr>
            {/foreach}
        </tbody>
    </table>

    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td height="10">&nbsp;</td>
        </tr>
    </table>
{/foreach}

{if isset($HOOK_DISPLAY_PDF) && $HOOK_DISPLAY_PDF}
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td>{$HOOK_DISPLAY_PDF}</td>
        </tr>
    </table>
{/if}
