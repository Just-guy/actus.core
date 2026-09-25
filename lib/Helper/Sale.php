<?php

namespace Actus\Core\Helper;

use Bitrix\Main\Loader;
use Bitrix\Main\SystemException;
use Bitrix\Sale\Basket;
use Bitrix\Sale\Fuser;

class Sale
{
	/**
	 * ID покупателя (FUser) для текущей сессии.
	 */
	public static function getFuserId(): int
	{
		return (int)Fuser::getId();
	}

	/**
	 * Корзина текущего покупателя на сайте.
	 */
	public static function loadBasket(?string $siteId = null): Basket
	{
		if (!Loader::includeModule('sale')) {
			throw new SystemException('Требуется модуль sale');
		}

		$siteId = $siteId ?: SITE_ID;

		return Basket::loadItemsForFUser(static::getFuserId(), $siteId);
	}
}
