<?php declare(strict_types = 1);

namespace Tests\Toolkit;

use Contributte\Fio\Entity\Transaction\Transaction;

final class CustomDomesticTransaction extends Transaction
{

	public const NAME = 'DomesticTransaction';

	public function isValid(): bool
	{
		return true;
	}

	/**
	 * @return mixed[]
	 */
	public function toArray(): array
	{
		return array_merge(parent::toArray(), ['date' => $this->date, 'bankCode' => '0300']);
	}

}
