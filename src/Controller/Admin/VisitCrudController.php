<?php

namespace App\Controller\Admin;

use App\Entity\Visit;
use App\Entity\User;
use App\Enum\VisitStatus;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;

#[IsGranted('ROLE_STUWRK')]
class VisitCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Visit::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            AssociationField::new('user'),

            DateField::new('date'),

            ChoiceField::new('visitStatus')
                ->setChoices([
                    'Scheduled' => VisitStatus::Scheduled,
                    'Completed' => VisitStatus::Completed,
                    'Cancelled' => VisitStatus::Cancelled,
                ]),
        ];
    }
}
