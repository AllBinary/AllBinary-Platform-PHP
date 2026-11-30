<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class AndroidKeyFactory extends \org\allbinary\android\ActivityFractureUtil {
    public $logUtil = null;
    public $UNKNOWN = null;
    public $KEYCODE_BUTTON_L1 = null;
    public $KEYCODE_BUTTON_R1 = null;
    public $KEYCODE_BUTTON_THUMBR = null;
    public $KEYCODE_BUTTON_THUMBL = null;
    public $KEYCODE_BUTTON_START = null;
    public $KEYCODE_BUTTON_MODE = null;
    public $KEYCODE_BUTTON_B = null;
    public $KEYCODE_BUTTON_A = null;
    public $KEYCODE_BUTTON_X = null;
    public $KEYCODE_BUTTON_Y = null;
    public $KEYCODE_BUTTON_L2 = null;
    public $KEYCODE_BUTTON_R2 = null;
    public $KEYCODE_BUTTON_SELECT = null;
    public $KEYCODE_BUTTON_C = null;
    public $KEYCODE_BUTTON_Z = null;
    public $KEYCODE_BUTTON_1 = null;
    public $KEYCODE_BUTTON_10 = null;
    public $KEYCODE_BUTTON_11 = null;
    public $KEYCODE_BUTTON_12 = null;
    public $KEYCODE_BUTTON_13 = null;
    public $KEYCODE_BUTTON_14 = null;
    public $KEYCODE_BUTTON_15 = null;
    public $KEYCODE_BUTTON_16 = null;
    public $KEYCODE_BUTTON_2 = null;
    public $KEYCODE_BUTTON_3 = null;
    public $KEYCODE_BUTTON_4 = null;
    public $KEYCODE_BUTTON_5 = null;
    public $KEYCODE_BUTTON_6 = null;
    public $KEYCODE_BUTTON_7 = null;
    public $KEYCODE_BUTTON_8 = null;
    public $KEYCODE_BUTTON_9 = null;
    public $SOFT_LEFT = null;
    public $SOFT_RIGHT = null;
    public $HOME = null;
    public $BACK = null;
    public $CALL = null;
    public $ENDCALL = null;
    public $ZERO = null;
    public $ONE = null;
    public $TWO = null;
    public $THREE = null;
    public $FOUR = null;
    public $FIVE = null;
    public $SIX = null;
    public $SEVEN = null;
    public $EIGHT = null;
    public $NINE = null;
    public $STAR = null;
    public $POUND = null;
    public $DPAD_UP = null;
    public $DPAD_DOWN = null;
    public $DPAD_LEFT = null;
    public $DPAD_RIGHT = null;
    public $DPAD_CENTER = null;
    public $VOLUME_UP = null;
    public $VOLUME_DOWN = null;
    public $POWER = null;
    public $CAMERA = null;
    public $CLEAR = null;
    public $A = null;
    public $B = null;
    public $C = null;
    public $D = null;
    public $E = null;
    public $F = null;
    public $G = null;
    public $H = null;
    public $I = null;
    public $J = null;
    public $K = null;
    public $L = null;
    public $M = null;
    public $N = null;
    public $O = null;
    public $P = null;
    public $Q = null;
    public $R = null;
    public $S = null;
    public $T = null;
    public $U = null;
    public $V = null;
    public $W = null;
    public $X = null;
    public $Y = null;
    public $Z = null;
    public $COMMA = null;
    public $PERIOD = null;
    public $ALT_LEFT = null;
    public $ALT_RIGHT = null;
    public $SHIFT_LEFT = null;
    public $SHIFT_RIGHT = null;
    public $TAB = null;
    public $SPACE = null;
    public $SYM = null;
    public $EXPLORER = null;
    public $ENVELOPE = null;
    public $ENTER = null;
    public $DEL = null;
    public $GRAVE = null;
    public $MINUS = null;
    public $EQUALS = null;
    public $LEFT_BRACKET = null;
    public $RIGHT_BRACKET = null;
    public $BACKSLASH = null;
    public $SEMICOLON = null;
    public $APOSTROPHE = null;
    public $SLASH = null;
    public $AT = null;
    public $NUM = null;
    public $HEADSETHOOK = null;
    public $FOCUS = null;
    public $PLUS = null;
    public $MENU = null;
    public $NOTIFICATION = null;
    public $SEARCH = null;
    public static $jci_AndroidKeyFactory = false;

    public static function jclinit() {
        if (self::$jci_AndroidKeyFactory) {
            return;
        }
        self::$jci_AndroidKeyFactory = true;
    }

    public function initFields_AndroidKeyFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->UNKNOWN = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_UNKNOWN, 'UNKNOWN');
        $this->KEYCODE_BUTTON_L1 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_R1 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_THUMBR = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_THUMBL = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_START = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_MODE = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_B = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_A = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_X = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_Y = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_L2 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_R2 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_SELECT = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_C = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_Z = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_1 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_10 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_11 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_12 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_13 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_14 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_15 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_16 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_2 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_3 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_4 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_5 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_6 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_7 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_8 = $this->UNKNOWN;
        $this->KEYCODE_BUTTON_9 = $this->UNKNOWN;
        $this->SOFT_LEFT = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_SOFT_LEFT, 'SOFT_LEFT');
        $this->SOFT_RIGHT = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_SOFT_RIGHT, 'SOFT_RIGHT');
        $this->HOME = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_HOME, 'HOME');
        $this->BACK = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BACK, 'BACK');
        $this->CALL = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_CALL, 'CALL');
        $this->ENDCALL = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_ENDCALL, 'ENDCALL');
        $this->ZERO = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_0, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $this->ONE = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_1, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->ONE);
        $this->TWO = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_2, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->TWO);
        $this->THREE = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_3, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->THREE);
        $this->FOUR = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_4, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->FOUR);
        $this->FIVE = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_5, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->FIVE);
        $this->SIX = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_6, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->SIX);
        $this->SEVEN = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_7, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->SEVEN);
        $this->EIGHT = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_8, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->EIGHT);
        $this->NINE = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_9, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->NINE);
        $this->STAR = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_STAR, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->STAR);
        $this->POUND = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_POUND, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->POUND);
        $this->DPAD_UP = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_DPAD_UP, 'UP');
        $this->DPAD_DOWN = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_DPAD_DOWN, 'DOWN');
        $this->DPAD_LEFT = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_DPAD_LEFT, 'LEFT');
        $this->DPAD_RIGHT = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_DPAD_RIGHT, 'RIGHT');
        $this->DPAD_CENTER = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_DPAD_CENTER, 'CENTER');
        $this->VOLUME_UP = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_VOLUME_UP, 'VOLUME_UP');
        $this->VOLUME_DOWN = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_VOLUME_DOWN, 'VOLUME_DOWN');
        $this->POWER = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_POWER, 'POWER');
        $this->CAMERA = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_CAMERA, 'CAMERA');
        $this->CLEAR = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_CLEAR, 'CLEAR');
        $this->A = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_A, 'A');
        $this->B = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_B, 'B');
        $this->C = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_C, 'C');
        $this->D = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_D, 'D');
        $this->E = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_E, 'E');
        $this->F = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_F, 'F');
        $this->G = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_G, 'G');
        $this->H = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_H, 'H');
        $this->I = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_I, 'I');
        $this->J = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_J, 'J');
        $this->K = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_K, 'K');
        $this->L = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_L, 'L');
        $this->M = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_M, 'M');
        $this->N = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_N, 'N');
        $this->O = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_O, 'O');
        $this->P = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_P, 'P');
        $this->Q = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_Q, 'Q');
        $this->R = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_R, 'R');
        $this->S = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_S, 'S');
        $this->T = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_T, 'T');
        $this->U = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_U, 'U');
        $this->V = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_V, 'V');
        $this->W = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_W, 'W');
        $this->X = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_X, 'X');
        $this->Y = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_Y, 'Y');
        $this->Z = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_Z, 'Z');
        $this->COMMA = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_COMMA, 'COMMA');
        $this->PERIOD = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_PERIOD, \org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP);
        $this->ALT_LEFT = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_ALT_LEFT, 'ALT_LEFT');
        $this->ALT_RIGHT = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_ALT_RIGHT, 'ALT_RIGHT');
        $this->SHIFT_LEFT = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_SHIFT_LEFT, 'SHIFT_LEFT');
        $this->SHIFT_RIGHT = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_SHIFT_RIGHT, 'SHIFT_RIGHT');
        $this->TAB = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_TAB, 'TAB');
        $this->SPACE = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_SPACE, 'SPACE');
        $this->SYM = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_SYM, 'SYM');
        $this->EXPLORER = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_EXPLORER, 'EXPLORER');
        $this->ENVELOPE = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_ENVELOPE, 'ENVELOPE');
        $this->ENTER = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_ENTER, 'ENTER');
        $this->DEL = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_DEL, 'DEL');
        $this->GRAVE = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_GRAVE, 'GRAVE');
        $this->MINUS = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_MINUS, 'MINUS');
        $this->EQUALS = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_EQUALS, 'EQUALS');
        $this->LEFT_BRACKET = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_LEFT_BRACKET, 'LEFT_BRACKET');
        $this->RIGHT_BRACKET = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_RIGHT_BRACKET, 'RIGHT_BRACKET');
        $this->BACKSLASH = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BACKSLASH, 'BACKSLASH');
        $this->SEMICOLON = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_SEMICOLON, 'SEMICOLON');
        $this->APOSTROPHE = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_APOSTROPHE, 'APOSTROPHE');
        $this->SLASH = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_SLASH, 'SLASH');
        $this->AT = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_AT, 'AT');
        $this->NUM = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_NUM, 'NUM');
        $this->HEADSETHOOK = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_HEADSETHOOK, 'HEADSETHOOK');
        $this->FOCUS = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_FOCUS, 'FOCUS');
        $this->PLUS = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_PLUS, 'PLUS');
        $this->MENU = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_MENU, 'MENU');
        $this->NOTIFICATION = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_NOTIFICATION, 'NOTIFICATION');
        $this->SEARCH = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_SEARCH, 'SEARCH');
        return $this;
    }

    public function jinit_AndroidKeyFactory_0() {
        $this->jinit_ActivityFractureUtil_0();
        $this->initFields_AndroidKeyFactory();
        return $this;
    }
    public function init_0() {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->logUtil->putF_3('Start/End', $this, $commonStrings->INIT);
    }
    public function isSubmission_1($input) {
        if (($input === $this->ENTER)) {
            return true;
        } else if (($input === $this->DPAD_CENTER)) {
            return true;
        }
        return false;
    }
    public function isDelete_1($input) {
        return false;
    }
    public function isBackSpace_1($input) {
        if (($input === $this->DEL)) {
            return true;
        }
        return false;
    }
    public function isLeft_1($input) {
        if (($input === $this->DPAD_LEFT)) {
            return true;
        }
        return false;
    }
    public function isRight_1($input) {
        if (($input === $this->DPAD_RIGHT)) {
            return true;
        }
        return false;
    }
    public function isUp_1($input) {
        if (($input === $this->DPAD_UP)) {
            return true;
        }
        return false;
    }
    public function isDown_1($input) {
        if (($input === $this->DPAD_DOWN)) {
            return true;
        }
        return false;
    }
    public function isEnter_1($input) {
        if (($input === $this->DPAD_CENTER)) {
            return true;
        } else if (($input === $this->ENTER)) {
            return true;
        } else if (($input === $this->CALL)) {
            return true;
        }
        return false;
    }
}

\org\allbinary\game\input\AndroidKeyFactory::jclinit();

