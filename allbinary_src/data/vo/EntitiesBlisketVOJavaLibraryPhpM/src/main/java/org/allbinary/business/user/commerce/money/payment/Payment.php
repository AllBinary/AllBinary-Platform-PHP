<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment;

class Payment extends \java\lang\Object_ implements \org\allbinary\business\user\commerce\money\payment\PaymentInterface, \org\allbinary\data\tree\dom\DomNodeInterface {
    public $name = null;
    public $expiration = null;
    public $encryption = null;
    public $number = null;
    public $id = null;
    public $type = null;
    public $tenderType = null;
    public $transactionType = null;
    public $aba = null;
    public $account = null;
    public $accountType = null;
    public $authorizationCode = null;
    public $checkNumber = null;
    public $checkType = null;
    public $driversLicense = null;
    public $magneticInkCheckReader = null;
    public $isDefault = false;
    public static $jci_Payment = false;

    public static function jclinit() {
        if (self::$jci_Payment) {
            return;
        }
        self::$jci_Payment = true;
    }

    public function initFields_Payment() {
        $this->isDefault = false;
        return $this;
    }
    public function jinit_Payment_1_HashMap($payment) {
        $this->jinit_Object_0();
        $this->initFields_Payment();
        $this->name = $payment->get_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$NAME);
        $this->type = $payment->get_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$TYPE);
        $this->expiration = $payment->get_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$EXPIRATION);
        $this->encryption = $payment->get_1(\org\allbinary\business\entry\EntryData::getInstance_0()->ENCRYPTION);
        $this->number = (new \org\allbinary\logic\control\crypt\SuperCrypt())->jinit_SuperCrypt_1(\JN::intValue_0(\JR::box('Integer', $this->encryption)))->decrypt_1($payment->get_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$NUMBER));
        $this->id = $payment->get_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$ID);
        $def = $payment->get_1(\org\allbinary\business\entry\EntryData::getInstance_0()->DEFAULT);
        if ((($def !== null) && (\JS::compareTo_1($def, \org\allbinary\business\entry\EntryData::getInstance_0()->DEFAULT) == 0))) {
            $this->isDefault = true;
        } else {
            $this->isDefault = false;
        }
        $this->tenderType = $payment->get_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$TENDERTYPE);
        $this->transactionType = $payment->get_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$TRANSACTIONTYPE);
        $this->aba = $payment->get_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$ABA);
        $this->account = $payment->get_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$ACCOUNT);
        $this->accountType = $payment->get_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$ACCOUNTTYPE);
        $this->authorizationCode = $payment->get_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$AUTHORIZATIONCODE);
        $this->checkNumber = $payment->get_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$CHECKNUMBER);
        $this->checkType = $payment->get_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$CHECKTYPE);
        $this->driversLicense = $payment->get_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$DRIVERSLICENSE);
        $this->magneticInkCheckReader = $payment->get_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$MAGNETICINKCHECKREADER);
        return $this;
    }
    public function jinit_Payment_1_ServletRequest($request) {
        $this->jinit_Object_0();
        $this->initFields_Payment();
        $this->name = $request->getParameter_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$NAME);
        $this->type = $request->getParameter_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$TYPE);
        $this->expiration = $request->getParameter_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$EXPIRATION);
        $this->number = $request->getParameter_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$NUMBER);
        $this->tenderType = $request->getParameter_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$TENDERTYPE);
        $this->transactionType = $request->getParameter_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$TRANSACTIONTYPE);
        $this->aba = $request->getParameter_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$ABA);
        $this->account = $request->getParameter_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$ACCOUNT);
        $this->accountType = $request->getParameter_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$ACCOUNTTYPE);
        $this->authorizationCode = $request->getParameter_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$AUTHORIZATIONCODE);
        $this->checkNumber = $request->getParameter_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$CHECKNUMBER);
        $this->checkType = $request->getParameter_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$CHECKTYPE);
        $this->driversLicense = $request->getParameter_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$DRIVERSLICENSE);
        $this->magneticInkCheckReader = $request->getParameter_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$MAGNETICINKCHECKREADER);
        return $this;
    }
    public function jinit_Payment_0() {
        $this->jinit_Object_0();
        $this->initFields_Payment();
        return $this;
    }
    public function isValid_0() {
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $aFalse = false;
        if ((($this->name === null) || (\JS::compareTo_1($this->name, $stringUtil->EMPTY_STRING) == 0))) {
            return $aFalse;
        }
        if ((($this->type === null) || (\JS::compareTo_1($this->type, $stringUtil->EMPTY_STRING) == 0))) {
            return $aFalse;
        }
        if ((($this->expiration === null) || (\JS::compareTo_1($this->expiration, $stringUtil->EMPTY_STRING) == 0))) {
            return $aFalse;
        }
        if ((($this->number === null) || (\JS::compareTo_1($this->number, $stringUtil->EMPTY_STRING) == 0))) {
            return $aFalse;
        }
        if ((\JS::length_0($this->number) > \org\allbinary\business\user\commerce\money\payment\types\CreditCardType::$MAXLEN)) {
            return $aFalse;
        }
        return true;
    }
    public function setTenderType_1($value) {
        $this->tenderType = $value;
    }
    public function setTransactionType_1($value) {
        $this->transactionType = $value;
    }
    public function setAuthorizationCode_1($value) {
        $this->authorizationCode = $value;
    }
    public function setCheckType_1($value) {
        $this->checkType = $value;
    }
    public function setCheckNumber_1($value) {
        $this->checkNumber = $value;
    }
    public function setDriversLicense_1($value) {
        $this->driversLicense = $value;
    }
    public function setMagneticInkCheckReader_1($value) {
        $this->magneticInkCheckReader = $value;
    }
    public function setAba_1($value) {
        $this->aba = $value;
    }
    public function setAccountType_1($value) {
        $this->accountType = $value;
    }
    public function setName_1($value) {
        $this->name = $value;
    }
    public function setType_1($value) {
        $this->type = $value;
    }
    public function setExpiration_1($value) {
        $this->expiration = $value;
    }
    public function setNumber_1($value) {
        $this->number = $value;
    }
    public function getId_0() {
        return $this->id;
    }
    public function getName_0() {
        return $this->name;
    }
    public function getType_0() {
        return $this->type;
    }
    public function getExpiration_0() {
        return $this->expiration;
    }
    public function getEncryption_0() {
        return $this->encryption;
    }
    public function getNumber_0() {
        return $this->number;
    }
    public function getTenderType_0() {
        return $this->tenderType;
    }
    public function getTransactionType_0() {
        return $this->transactionType;
    }
    public function getAba_0() {
        return $this->aba;
    }
    public function getAccount_0() {
        return $this->account;
    }
    public function getAccountType_0() {
        return $this->accountType;
    }
    public function getAuthorizationCode_0() {
        return $this->authorizationCode;
    }
    public function getCheckNumber_0() {
        return $this->checkNumber;
    }
    public function getCheckType_0() {
        return $this->checkType;
    }
    public function getDriversLicense_0() {
        return $this->driversLicense;
    }
    public function getMagneticInkCheckReader_0() {
        return $this->magneticInkCheckReader;
    }
    public function getLastFour_0() {
        if (((\JS::length_0($this->number) > \org\allbinary\business\user\commerce\money\payment\PaymentData::$MIN) && (\JS::length_0($this->number) <= \org\allbinary\business\user\commerce\money\payment\PaymentData::$MAX))) {
            return \JS::substring_1($this->number, \JR::i32(\JS::length_0($this->number) - 4));
        } else {
            return 'Invalid #';
        }
    }
    public function isDefault_0() {
        return $this->isDefault;
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$NAME, $this->name);
        $hashMap->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$TYPE, $this->type);
        $hashMap->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$EXPIRATION, $this->expiration);
        $hashMap->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$NUMBER, $this->getLastFour_0());
        $hashMap->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$TENDERTYPE, $this->tenderType);
        $hashMap->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$TRANSACTIONTYPE, $this->transactionType);
        $hashMap->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$ABA, $this->aba);
        $hashMap->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$ACCOUNT, $this->account);
        $hashMap->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$ACCOUNTTYPE, $this->accountType);
        $hashMap->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$AUTHORIZATIONCODE, $this->authorizationCode);
        $hashMap->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$CHECKNUMBER, $this->checkNumber);
        $hashMap->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$DRIVERSLICENSE, $this->driversLicense);
        $hashMap->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$MAGNETICINKCHECKREADER, $this->magneticInkCheckReader);
        if ($this->isDefault) {
            $hashMap->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->DEFAULT, \org\allbinary\business\entry\EntryData::getInstance_0()->DEFAULT);
        } else {
            $hashMap->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->DEFAULT, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        }
        return $hashMap;
    }
    public function toXmlNode_1($document) {
        $hashMap = $this->toHashMap_0();
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\money\payment\PaymentData::$PAYMENT, $hashMap);
        return $node;
    }
    public function toXmlDoc_0() {
        return null;
    }
    public function view_0() {
        return null;
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function validationInfo_0() {
        return null;
    }
    public function jinit_Payment_1($a1) {
        if (\JR::isA($a1, 'HashMap')) {
            return $this->jinit_Payment_1_HashMap($a1);
        }
        if (\JR::isA($a1, 'ServletRequest')) {
            return $this->jinit_Payment_1_ServletRequest($a1);
        }
        return $this->jinit_Payment_1_HashMap($a1);
    }
}

\org\allbinary\business\user\commerce\money\payment\Payment::jclinit();

