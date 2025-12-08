<?php

namespace App\Controller\Admin;

use App\Entity\UserOrder;
use App\Enum\OrderStatus;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;

#[IsGranted('ROLE_STUWRK')]
class UserOrderCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return UserOrder::class;
    }

    #[\Override]
    public function configureFields(string $pageName): iterable
    {
        return [
            AssociationField::new('user'),
            AssociationField::new('userVisit'),
            ChoiceField::new('status')
                ->setChoices(OrderStatus::cases())
                ->renderExpanded(false)
                ->setLabel('Status'),
            DateTimeField::new('creationDate'),
        ];
    }
}
