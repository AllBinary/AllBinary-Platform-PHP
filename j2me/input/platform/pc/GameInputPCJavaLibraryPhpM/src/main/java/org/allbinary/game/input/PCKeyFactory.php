<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class PCKeyFactory extends \java\lang\Object_ {
    public $keyEventWrapper = null;
    public $UNKNOWN = null;
    public $ENTER = null;
    public $_A = null;
    public $_B = null;
    public $_C = null;
    public $_D = null;
    public $_E = null;
    public $_F = null;
    public $_G = null;
    public $_H = null;
    public $_I = null;
    public $_J = null;
    public $_K = null;
    public $_L = null;
    public $_M = null;
    public $_N = null;
    public $_O = null;
    public $_P = null;
    public $_Q = null;
    public $_R = null;
    public $_S = null;
    public $_T = null;
    public $_U = null;
    public $_V = null;
    public $_W = null;
    public $_X = null;
    public $_Y = null;
    public $_Z = null;
    public $a = null;
    public $b = null;
    public $c = null;
    public $d = null;
    public $e = null;
    public $f = null;
    public $g = null;
    public $h = null;
    public $i = null;
    public $j = null;
    public $k = null;
    public $l = null;
    public $m = null;
    public $n = null;
    public $o = null;
    public $p = null;
    public $q = null;
    public $r = null;
    public $s = null;
    public $t = null;
    public $u = null;
    public $v = null;
    public $w = null;
    public $x = null;
    public $y = null;
    public $z = null;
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
    public $DPAD_UP = null;
    public $DPAD_DOWN = null;
    public $DPAD_LEFT = null;
    public $DPAD_RIGHT = null;
    public $DPAD_UP2 = null;
    public $DPAD_DOWN2 = null;
    public $DPAD_LEFT2 = null;
    public $DPAD_RIGHT2 = null;
    public $COMMA = null;
    public $SPACE = null;
    public $DEL = null;
    public $STAR = null;
    public $QUESTION = null;
    public $PERIOD = null;
    public $ESCAPE = null;
    public $BACK_SPACE = null;
    public static $jci_PCKeyFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_PCKeyFactory) {
            return;
        }
        self::$jci_PCKeyFactory = true;
        self::$SINGLETON = (new \org\allbinary\game\input\PCKeyFactory())->jinit_PCKeyFactory_0();
    }

    public function initFields_PCKeyFactory() {
        $this->keyEventWrapper = \org\allbinary\game\input\ABKeyEventWrapper::getInstance_0();
        $this->UNKNOWN = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_UNDEFINED, 'UNKNOWN');
        $this->ENTER = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(5, 'Enter');
        $this->_A = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_A, 'A');
        $this->_B = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_B, 'B');
        $this->_C = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_C, 'C');
        $this->_D = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_D, 'D');
        $this->_E = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_E, 'E');
        $this->_F = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_F, 'F');
        $this->_G = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_G, 'G');
        $this->_H = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_H, 'H');
        $this->_I = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_I, 'I');
        $this->_J = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_J, 'J');
        $this->_K = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_K, 'K');
        $this->_L = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_L, 'L');
        $this->_M = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_M, 'M');
        $this->_N = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_N, 'N');
        $this->_O = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_O, 'O');
        $this->_P = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_P, 'P');
        $this->_Q = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_Q, 'Q');
        $this->_R = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_R, 'R');
        $this->_S = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_S, 'S');
        $this->_T = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_T, 'T');
        $this->_U = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_U, 'U');
        $this->_V = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_V, 'V');
        $this->_W = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_W, 'W');
        $this->_X = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_X, 'X');
        $this->_Y = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_Y, 'Y');
        $this->_Z = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_Z, 'Z');
        $this->a = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(97, 'a');
        $this->b = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(98, 'b');
        $this->c = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(99, 'c');
        $this->d = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(100, 'd');
        $this->e = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(101, 'e');
        $this->f = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(102, 'f');
        $this->g = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(103, 'g');
        $this->h = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(104, 'h');
        $this->i = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(105, 'i');
        $this->j = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(106, 'j');
        $this->k = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(107, 'k');
        $this->l = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(108, 'l');
        $this->m = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(109, 'm');
        $this->n = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(110, 'n');
        $this->o = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(111, 'o');
        $this->p = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(112, 'p');
        $this->q = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(113, 'q');
        $this->r = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(114, 'r');
        $this->s = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(115, 's');
        $this->t = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(116, 't');
        $this->u = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(117, 'u');
        $this->v = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(118, 'v');
        $this->w = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(119, 'w');
        $this->x = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(120, \org\allbinary\math\PositionStrings::getInstance_0()->X);
        $this->y = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(121, \org\allbinary\math\PositionStrings::getInstance_0()->Y);
        $this->z = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(122, 'z');
        $this->ZERO = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_0, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $this->ONE = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_1, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->ONE);
        $this->TWO = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_2, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->TWO);
        $this->THREE = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_3, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->THREE);
        $this->FOUR = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_4, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->FOUR);
        $this->FIVE = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_5, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->FIVE);
        $this->SIX = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_6, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->SIX);
        $this->SEVEN = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_7, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->SEVEN);
        $this->EIGHT = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_8, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->EIGHT);
        $this->NINE = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_9, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->NINE);
        $this->DPAD_UP = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_UP, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->UP);
        $this->DPAD_DOWN = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_DOWN, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->DOWN);
        $this->DPAD_LEFT = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_LEFT, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->LEFT);
        $this->DPAD_RIGHT = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_RIGHT, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->RIGHT);
        $this->DPAD_UP2 = $this->DPAD_UP;
        $this->DPAD_DOWN2 = $this->DPAD_DOWN;
        $this->DPAD_LEFT2 = $this->DPAD_LEFT;
        $this->DPAD_RIGHT2 = $this->DPAD_RIGHT;
        $this->COMMA = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_COMMA, 'COMMA');
        $this->SPACE = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_SPACE, 'SPACE');
        $this->DEL = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_DELETE, 'DEL');
        $this->STAR = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(42, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->STAR);
        $this->QUESTION = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2(47, '?');
        $this->PERIOD = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_PERIOD, \org\allbinary\string\CommonSeps::getInstance_0()->PERIOD);
        $this->ESCAPE = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_ESCAPE, 'Esc');
        $this->BACK_SPACE = (new \org\allbinary\game\input\PCGameKey())->jinit_PCGameKey_2($this->keyEventWrapper->VK_BACK_SPACE, 'Backspace');
        return $this;
    }

    public function jinit_PCKeyFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PCKeyFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function isSubmission_1($input) {
        if (($input === $this->ENTER)) {
            return true;
        }
        return false;
    }
    public function isDelete_1($input) {
        if (($input === $this->DEL)) {
            return true;
        }
        return false;
    }
    public function isBackSpace_1($input) {
        if (($input === $this->BACK_SPACE)) {
            return true;
        }
        return false;
    }
    public function isUp_1($input) {
        if ((($input === $this->DPAD_UP) || ($input === $this->DPAD_UP2))) {
            return true;
        }
        return false;
    }
    public function isDown_1($input) {
        if ((($input === $this->DPAD_DOWN) || ($input === $this->DPAD_DOWN2))) {
            return true;
        }
        return false;
    }
    public function isLeft_1($input) {
        if ((($input === $this->DPAD_LEFT) || ($input === $this->DPAD_LEFT2))) {
            return true;
        }
        return false;
    }
    public function isRight_1($input) {
        if ((($input === $this->DPAD_RIGHT) || ($input === $this->DPAD_RIGHT2))) {
            return true;
        }
        return false;
    }
    public function isEnter_1($input) {
        if (($input === $this->ENTER)) {
            return true;
        }
        return false;
    }
}

\org\allbinary\game\input\PCKeyFactory::jclinit();

