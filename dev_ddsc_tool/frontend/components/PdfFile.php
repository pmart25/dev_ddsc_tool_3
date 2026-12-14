<?php

namespace frontend\components;

use TCPDF;
use Yii;
use yii\helpers\ArrayHelper;
use common\models\Company;


class PdfFile extends TCPDF
{
    public function Header(): void
    {
        $image_file = \Yii::getAlias('@common') . '/asset_files/images/logo-pdf.jpg';
        $this->Image($image_file, 10, 10, 0, 10, palign: 'R');
    }

    public function Footer(): void
    {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $company = Company::findIdentity((int)Yii::$app->session->get('companyId'));
        $companyName = $company->name;
        $companyStreet = $company->street;
        $companyStreetNumber = $company->street_number;
        $companyZip = $company->zip_code;
        $companyCity = $company->city;
        $companyCountry = $company->country;
        $companyDetails = implode(' ', [
            $companyName,
            $companyStreet." ".$companyStreetNumber,
            $companyZip." ". $companyCity,
            $companyCountry
        ]);

        $this->Cell(0, 10, $companyDetails);

        $this->Cell(0, 10, 'Seite ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, 0, 'R');
    }
}
