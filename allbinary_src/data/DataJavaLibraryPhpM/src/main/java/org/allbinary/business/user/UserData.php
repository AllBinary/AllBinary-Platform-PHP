<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user;

class UserData extends \java\lang\Object_ {
    public static $jci_UserData = false;
    public static $MAXLEN = 250;
    public static $NAME = 'USER_NAME';
    public static $USERNAME = 'CUSTOMER_USER_NAME';
    public static $PASSWORD = 'CUSTOMER_PASSWORD';
    public static $PREFIXNAME = 'CUSTOMER_PREFIX_NAME';
    public static $FIRSTNAME = 'CUSTOMER_FIRST_NAME';
    public static $LASTNAME = 'CUSTOMER_LAST_NAME';
    public static $MIDDLENAME = 'CUSTOMER_MIDDLE_NAME';
    public static $SUFFIXNAME = 'CUSTOMER_SUFFIX_NAME';
    public static $COMPANY = 'CUSTOMER_COMPANY';
    public static $POSITIONATCOMPANY = 'CUSTOMER_POSITION_AT_COMPANY';
    public static $MAINEMAIL = 'CUSTOMER_MAIN_EMAIL';
    public static $SECONDARYEMAIL = 'CUSTOMER_SECONDARY_EMAIL';
    public static $HOMEPHONE = 'CUSTOMER_HOME_PHONE';
    public static $CELLPHONE = 'CUSTOMER_CELL_PHONE';
    public static $WORKPHONE = 'CUSTOMER_WORK_PHONE';
    public static $OTHERCONTACT = 'CUSTOMER_OTHER_CONTACT';
    public static $ELECTRONICDEVICE = 'CUSTOMER_ELECTRONIC_DEVICE';
    public static $FAX = 'CUSTOMER_FAX';
    public static $SECRET = 'CUSTOMER_SECRET';
    public static $PERMISSIONS = 'CUSTOMER_PERMISSIONS';
    public static $CONFIGURATION = 'CUSTOMER_CONFIGURATION';

    public static function jclinit() {
        if (self::$jci_UserData) {
            return;
        }
        self::$jci_UserData = true;
    }

    public function initFields_UserData() {
        return $this;
    }
    public function jinit_UserData_0() {
        $this->jinit_Object_0();
        $this->initFields_UserData();
        return $this;
    }
}

\org\allbinary\business\user\UserData::jclinit();

