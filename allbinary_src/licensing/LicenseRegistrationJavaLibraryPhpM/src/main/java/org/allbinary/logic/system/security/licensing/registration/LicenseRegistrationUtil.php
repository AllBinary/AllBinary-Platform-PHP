<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing\registration;

class LicenseRegistrationUtil extends \java\lang\Object_ {
    public static $jci_LicenseRegistrationUtil = false;

    public static function jclinit() {
        if (self::$jci_LicenseRegistrationUtil) {
            return;
        }
        self::$jci_LicenseRegistrationUtil = true;
    }

    public function initFields_LicenseRegistrationUtil() {
        return $this;
    }
    public function jinit_LicenseRegistrationUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_LicenseRegistrationUtil();
        return $this;
    }
    public static function process_2($abeClientInformation, $registrationId) {
        try {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            \org\allbinary\logic\communication\log\PreLogUtil::put_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->START_LABEL) . 'License Registration'), 'LicenseRegistrationUtil', $commonStrings->PROCESS);
            $registrationConfiguration = \org\allbinary\logic\system\security\licensing\registration\RegistrationConfiguration::getInstance_0();
            $registrationConfiguration->setRegistrationCode_1($registrationId);
            $registrationConfiguration->write_0();
            $hashtable = $abeClientInformation->toHashtable_0();
            $hashtable->put_2(\org\allbinary\logic\system\security\licensing\registration\RegistrationConfiguration::getInstance_0()->NAME, $registrationId);
            $hashtable->put_2('message', \org\allbinary\canvas\SpecialMessageUtil::getInstance_0()->get_0());
            (new \org\allbinary\logic\system\security\licensing\registration\XmlRpcRemoteLicenseRegistrationClient())->jinit_XmlRpcRemoteLicenseRegistrationClient_1($abeClientInformation)->get_1($hashtable);
        } catch (\Throwable $jxN68332) {
            $jcN68332 = \JR::caught($jxN68332);
            if (($jcN68332 instanceof \java\lang\Exception)) {
                $e = $jcN68332;
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('License Registration Exception', 'LicenseRegistrationUtil', 'License Registration', $e);
            } else {
                throw $jxN68332;
            }
        }
    }
}

\org\allbinary\logic\system\security\licensing\registration\LicenseRegistrationUtil::jclinit();

