<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "comunidadinfo.php" ?>
<?php include "userfn7.php" ?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php

// Create page object
$comunidad_add = new ccomunidad_add();
$Page =& $comunidad_add;

// Page init
$comunidad_add->Page_Init();

// Page main
$comunidad_add->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var comunidad_add = new ew_Page("comunidad_add");

// page properties
comunidad_add.PageID = "add"; // page ID
comunidad_add.FormID = "fcomunidadadd"; // form ID
var EW_PAGE_ID = comunidad_add.PageID; // for backward compatibility

// extend page with ValidateForm function
comunidad_add.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_com_dep_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($comunidad->com_dep_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_com_prv_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($comunidad->com_prv_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_com_mun_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($comunidad->com_mun_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_com_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($comunidad->com_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_com_pob"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($comunidad->com_pob->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_com_hom"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($comunidad->com_hom->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_com_muj"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($comunidad->com_muj->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_com_viv"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($comunidad->com_viv->FldErrMsg()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
comunidad_add.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
comunidad_add.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
comunidad_add.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
// To include another .js script, use:
// ew_ClientScriptInclude("my_javascript.js"); 
//-->

</script>
<p><span class="phpmaker"><?php echo $Language->Phrase("Add") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $comunidad->TableCaption() ?><br><br>
<a href="<?php echo $comunidad->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$comunidad_add->ShowMessage();
?>
<form name="fcomunidadadd" id="fcomunidadadd" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return comunidad_add.ValidateForm(this);">
<p>
<input type="hidden" name="t" id="t" value="comunidad">
<input type="hidden" name="a_add" id="a_add" value="A">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($comunidad->com_dep_cod->Visible) { // com_dep_cod ?>
	<tr<?php echo $comunidad->com_dep_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_dep_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $comunidad->com_dep_cod->CellAttributes() ?>><span id="el_com_dep_cod">
<?php $comunidad->com_dep_cod->EditAttrs["onchange"] = "ew_UpdateOpt('x_com_prv_cod','x_com_dep_cod',true); " . @$comunidad->com_dep_cod->EditAttrs["onchange"]; ?>
<select id="x_com_dep_cod" name="x_com_dep_cod" title="<?php echo $comunidad->com_dep_cod->FldTitle() ?>"<?php echo $comunidad->com_dep_cod->EditAttributes() ?>>
<?php
if (is_array($comunidad->com_dep_cod->EditValue)) {
	$arwrk = $comunidad->com_dep_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($comunidad->com_dep_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
		if ($selwrk <> "") $emptywrk = FALSE;
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $arwrk[$rowcntwrk][1] ?>
</option>
<?php
	}
}
?>
</select>
<?php
$sSqlWrk = "SELECT `dep_cod`, `dep_nom`, '' AS Disp2Fld FROM `departamento`";
$sWhereWrk = "";
if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
$sSqlWrk = TEAencrypt($sSqlWrk, EW_RANDOM_KEY);
?>
<input type="hidden" name="s_x_com_dep_cod" id="s_x_com_dep_cod" value="<?php echo $sSqlWrk; ?>">
<input type="hidden" name="lft_x_com_dep_cod" id="lft_x_com_dep_cod" value="">
</span><?php echo $comunidad->com_dep_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_prv_cod->Visible) { // com_prv_cod ?>
	<tr<?php echo $comunidad->com_prv_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_prv_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $comunidad->com_prv_cod->CellAttributes() ?>><span id="el_com_prv_cod">
<?php $comunidad->com_prv_cod->EditAttrs["onchange"] = "ew_UpdateOpt('x_com_mun_cod','x_com_prv_cod',true); " . @$comunidad->com_prv_cod->EditAttrs["onchange"]; ?>
<select id="x_com_prv_cod" name="x_com_prv_cod" title="<?php echo $comunidad->com_prv_cod->FldTitle() ?>"<?php echo $comunidad->com_prv_cod->EditAttributes() ?>>
<?php
if (is_array($comunidad->com_prv_cod->EditValue)) {
	$arwrk = $comunidad->com_prv_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($comunidad->com_prv_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
		if ($selwrk <> "") $emptywrk = FALSE;
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $arwrk[$rowcntwrk][1] ?>
</option>
<?php
	}
}
?>
</select>
<?php
$sSqlWrk = "SELECT `prv_cod`, `prv_nom`, '' AS Disp2Fld FROM `provincia`";
$sWhereWrk = "`prv_dep_cod` IN ({filter_value})";
if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
$sSqlWrk = TEAencrypt($sSqlWrk, EW_RANDOM_KEY);
?>
<input type="hidden" name="s_x_com_prv_cod" id="s_x_com_prv_cod" value="<?php echo $sSqlWrk; ?>">
<input type="hidden" name="lft_x_com_prv_cod" id="lft_x_com_prv_cod" value="1">
</span><?php echo $comunidad->com_prv_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_mun_cod->Visible) { // com_mun_cod ?>
	<tr<?php echo $comunidad->com_mun_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_mun_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $comunidad->com_mun_cod->CellAttributes() ?>><span id="el_com_mun_cod">
<select id="x_com_mun_cod" name="x_com_mun_cod" title="<?php echo $comunidad->com_mun_cod->FldTitle() ?>"<?php echo $comunidad->com_mun_cod->EditAttributes() ?>>
<?php
if (is_array($comunidad->com_mun_cod->EditValue)) {
	$arwrk = $comunidad->com_mun_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($comunidad->com_mun_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
		if ($selwrk <> "") $emptywrk = FALSE;
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $arwrk[$rowcntwrk][1] ?>
</option>
<?php
	}
}
?>
</select>
<?php
$sSqlWrk = "SELECT `mun_cod`, `mun_nom`, '' AS Disp2Fld FROM `municipio`";
$sWhereWrk = "`mun_prv_cod` IN ({filter_value})";
if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
$sSqlWrk = TEAencrypt($sSqlWrk, EW_RANDOM_KEY);
?>
<input type="hidden" name="s_x_com_mun_cod" id="s_x_com_mun_cod" value="<?php echo $sSqlWrk; ?>">
<input type="hidden" name="lft_x_com_mun_cod" id="lft_x_com_mun_cod" value="3">
</span><?php echo $comunidad->com_mun_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_cor->Visible) { // com_cor ?>
	<tr<?php echo $comunidad->com_cor->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_cor->FldCaption() ?></td>
		<td<?php echo $comunidad->com_cor->CellAttributes() ?>><span id="el_com_cor">
<input type="text" name="x_com_cor" id="x_com_cor" title="<?php echo $comunidad->com_cor->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $comunidad->com_cor->EditValue ?>"<?php echo $comunidad->com_cor->EditAttributes() ?>>
</span><?php echo $comunidad->com_cor->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_cod->Visible) { // com_cod ?>
	<tr<?php echo $comunidad->com_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $comunidad->com_cod->CellAttributes() ?>><span id="el_com_cod">
<input type="text" name="x_com_cod" id="x_com_cod" title="<?php echo $comunidad->com_cod->FldTitle() ?>" size="30" maxlength="40" value="<?php echo $comunidad->com_cod->EditValue ?>"<?php echo $comunidad->com_cod->EditAttributes() ?>>
</span><?php echo $comunidad->com_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_nom->Visible) { // com_nom ?>
	<tr<?php echo $comunidad->com_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_nom->FldCaption() ?></td>
		<td<?php echo $comunidad->com_nom->CellAttributes() ?>><span id="el_com_nom">
<input type="text" name="x_com_nom" id="x_com_nom" title="<?php echo $comunidad->com_nom->FldTitle() ?>" size="30" maxlength="150" value="<?php echo $comunidad->com_nom->EditValue ?>"<?php echo $comunidad->com_nom->EditAttributes() ?>>
</span><?php echo $comunidad->com_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_clo->Visible) { // com_clo ?>
	<tr<?php echo $comunidad->com_clo->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_clo->FldCaption() ?></td>
		<td<?php echo $comunidad->com_clo->CellAttributes() ?>><span id="el_com_clo">
<input type="text" name="x_com_clo" id="x_com_clo" title="<?php echo $comunidad->com_clo->FldTitle() ?>" size="30" maxlength="20" value="<?php echo $comunidad->com_clo->EditValue ?>"<?php echo $comunidad->com_clo->EditAttributes() ?>>
</span><?php echo $comunidad->com_clo->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_pob->Visible) { // com_pob ?>
	<tr<?php echo $comunidad->com_pob->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_pob->FldCaption() ?></td>
		<td<?php echo $comunidad->com_pob->CellAttributes() ?>><span id="el_com_pob">
<input type="text" name="x_com_pob" id="x_com_pob" title="<?php echo $comunidad->com_pob->FldTitle() ?>" size="30" value="<?php echo $comunidad->com_pob->EditValue ?>"<?php echo $comunidad->com_pob->EditAttributes() ?>>
</span><?php echo $comunidad->com_pob->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_hom->Visible) { // com_hom ?>
	<tr<?php echo $comunidad->com_hom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_hom->FldCaption() ?></td>
		<td<?php echo $comunidad->com_hom->CellAttributes() ?>><span id="el_com_hom">
<input type="text" name="x_com_hom" id="x_com_hom" title="<?php echo $comunidad->com_hom->FldTitle() ?>" size="30" value="<?php echo $comunidad->com_hom->EditValue ?>"<?php echo $comunidad->com_hom->EditAttributes() ?>>
</span><?php echo $comunidad->com_hom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_muj->Visible) { // com_muj ?>
	<tr<?php echo $comunidad->com_muj->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_muj->FldCaption() ?></td>
		<td<?php echo $comunidad->com_muj->CellAttributes() ?>><span id="el_com_muj">
<input type="text" name="x_com_muj" id="x_com_muj" title="<?php echo $comunidad->com_muj->FldTitle() ?>" size="30" value="<?php echo $comunidad->com_muj->EditValue ?>"<?php echo $comunidad->com_muj->EditAttributes() ?>>
</span><?php echo $comunidad->com_muj->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_viv->Visible) { // com_viv ?>
	<tr<?php echo $comunidad->com_viv->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_viv->FldCaption() ?></td>
		<td<?php echo $comunidad->com_viv->CellAttributes() ?>><span id="el_com_viv">
<input type="text" name="x_com_viv" id="x_com_viv" title="<?php echo $comunidad->com_viv->FldTitle() ?>" size="30" value="<?php echo $comunidad->com_viv->EditValue ?>"<?php echo $comunidad->com_viv->EditAttributes() ?>>
</span><?php echo $comunidad->com_viv->CustomMsg ?></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="btnAction" id="btnAction" value="<?php echo ew_BtnCaption($Language->Phrase("AddBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--
ew_UpdateOpts([['x_com_prv_cod','x_com_dep_cod',false],
['x_com_mun_cod','x_com_prv_cod',false],
['x_com_dep_cod','x_com_dep_cod',false]]);

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$comunidad_add->Page_Terminate();
?>
<?php

//
// Page class
//
class ccomunidad_add {

	// Page ID
	var $PageID = 'add';

	// Table name
	var $TableName = 'comunidad';

	// Page object name
	var $PageObjName = 'comunidad_add';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $comunidad;
		if ($comunidad->UseTokenInUrl) $PageUrl .= "t=" . $comunidad->TableVar . "&"; // Add page token
		return $PageUrl;
	}

	// Page URLs
	var $AddUrl;
	var $EditUrl;
	var $CopyUrl;
	var $DeleteUrl;
	var $ViewUrl;
	var $ListUrl;

	// Export URLs
	var $ExportPrintUrl;
	var $ExportHtmlUrl;
	var $ExportExcelUrl;
	var $ExportWordUrl;
	var $ExportXmlUrl;
	var $ExportCsvUrl;

	// Update URLs
	var $InlineAddUrl;
	var $InlineCopyUrl;
	var $InlineEditUrl;
	var $GridAddUrl;
	var $GridEditUrl;
	var $MultiDeleteUrl;
	var $MultiUpdateUrl;

	// Message
	function getMessage() {
		return @$_SESSION[EW_SESSION_MESSAGE];
	}

	function setMessage($v) {
		if (@$_SESSION[EW_SESSION_MESSAGE] <> "") { // Append
			$_SESSION[EW_SESSION_MESSAGE] .= "<br>" . $v;
		} else {
			$_SESSION[EW_SESSION_MESSAGE] = $v;
		}
	}

	// Show message
	function ShowMessage() {
		$sMessage = $this->getMessage();
		$this->Message_Showing($sMessage);
		if ($sMessage <> "") { // Message in Session, display
			echo "<p><span class=\"ewMessage\">" . $sMessage . "</span></p>";
			$_SESSION[EW_SESSION_MESSAGE] = ""; // Clear message in Session
		}
	}

	// Validate page request
	function IsPageRequest() {
		global $objForm, $comunidad;
		if ($comunidad->UseTokenInUrl) {
			if ($objForm)
				return ($comunidad->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($comunidad->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccomunidad_add() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (comunidad)
		$GLOBALS["comunidad"] = new ccomunidad();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'add', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'comunidad', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $comunidad;

		// Create form object
		$objForm = new cFormObj();

		// Global Page Loading event (in userfn*.php)
		Page_Loading();

		// Page Load event
		$this->Page_Load();
	}

	//
	// Page_Terminate
	//
	function Page_Terminate($url = "") {
		global $conn;

		// Page Unload event
		$this->Page_Unload();

		// Global Page Unloaded event (in userfn*.php)
		Page_Unloaded();

		 // Close connection
		$conn->Close();

		// Go to URL if specified
		$this->Page_Redirecting($url);
		if ($url <> "") {
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			header("Location: " . $url);
		}
		exit();
	}
	var $sDbMasterFilter = "";
	var $sDbDetailFilter = "";
	var $lPriv = 0;

	// 
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsFormError, $comunidad;

		// Load key values from QueryString
		$bCopy = TRUE;
		if (@$_GET["com_dep_cod"] != "") {
		  $comunidad->com_dep_cod->setQueryStringValue($_GET["com_dep_cod"]);
		} else {
		  $bCopy = FALSE;
		}
		if (@$_GET["com_prv_cod"] != "") {
		  $comunidad->com_prv_cod->setQueryStringValue($_GET["com_prv_cod"]);
		} else {
		  $bCopy = FALSE;
		}
		if (@$_GET["com_mun_cod"] != "") {
		  $comunidad->com_mun_cod->setQueryStringValue($_GET["com_mun_cod"]);
		} else {
		  $bCopy = FALSE;
		}
		if (@$_GET["com_cod"] != "") {
		  $comunidad->com_cod->setQueryStringValue($_GET["com_cod"]);
		} else {
		  $bCopy = FALSE;
		}

		// Process form if post back
		if (@$_POST["a_add"] <> "") {
		   $comunidad->CurrentAction = $_POST["a_add"]; // Get form action
		  $this->LoadFormValues(); // Load form values

			// Validate form
			if (!$this->ValidateForm()) {
				$comunidad->CurrentAction = "I"; // Form error, reset action
				$this->setMessage($gsFormError);
			}
		} else { // Not post back
		  if ($bCopy) {
		    $comunidad->CurrentAction = "C"; // Copy record
		  } else {
		    $comunidad->CurrentAction = "I"; // Display blank record
		    $this->LoadDefaultValues(); // Load default values
		  }
		}

		// Perform action based on action code
		switch ($comunidad->CurrentAction) {
		  case "I": // Blank record, no action required
				break;
		  case "C": // Copy an existing record
		   if (!$this->LoadRow()) { // Load record based on key
		      $this->setMessage($Language->Phrase("NoRecord")); // No record found
		      $this->Page_Terminate("comunidadlist.php"); // No matching record, return to list
		    }
				break;
		  case "A": // ' Add new record
				$comunidad->SendEmail = TRUE; // Send email on add success
		    if ($this->AddRow()) { // Add successful
		      $this->setMessage($Language->Phrase("AddSuccess")); // Set up success message
					$sReturnUrl = $comunidad->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Clean up and return
		    } else {
		      $this->RestoreFormValues(); // Add failed, restore form values
		    }
		}

		// Render row based on row type
		$comunidad->RowType = EW_ROWTYPE_ADD;  // Render add type

		// Render row
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $comunidad;

		// Get upload data
	}

	// Load default values
	function LoadDefaultValues() {
		global $comunidad;
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $comunidad;
		$comunidad->com_dep_cod->setFormValue($objForm->GetValue("x_com_dep_cod"));
		$comunidad->com_prv_cod->setFormValue($objForm->GetValue("x_com_prv_cod"));
		$comunidad->com_mun_cod->setFormValue($objForm->GetValue("x_com_mun_cod"));
		$comunidad->com_cor->setFormValue($objForm->GetValue("x_com_cor"));
		$comunidad->com_cod->setFormValue($objForm->GetValue("x_com_cod"));
		$comunidad->com_nom->setFormValue($objForm->GetValue("x_com_nom"));
		$comunidad->com_clo->setFormValue($objForm->GetValue("x_com_clo"));
		$comunidad->com_pob->setFormValue($objForm->GetValue("x_com_pob"));
		$comunidad->com_hom->setFormValue($objForm->GetValue("x_com_hom"));
		$comunidad->com_muj->setFormValue($objForm->GetValue("x_com_muj"));
		$comunidad->com_viv->setFormValue($objForm->GetValue("x_com_viv"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $comunidad;
		$comunidad->com_dep_cod->CurrentValue = $comunidad->com_dep_cod->FormValue;
		$comunidad->com_prv_cod->CurrentValue = $comunidad->com_prv_cod->FormValue;
		$comunidad->com_mun_cod->CurrentValue = $comunidad->com_mun_cod->FormValue;
		$comunidad->com_cor->CurrentValue = $comunidad->com_cor->FormValue;
		$comunidad->com_cod->CurrentValue = $comunidad->com_cod->FormValue;
		$comunidad->com_nom->CurrentValue = $comunidad->com_nom->FormValue;
		$comunidad->com_clo->CurrentValue = $comunidad->com_clo->FormValue;
		$comunidad->com_pob->CurrentValue = $comunidad->com_pob->FormValue;
		$comunidad->com_hom->CurrentValue = $comunidad->com_hom->FormValue;
		$comunidad->com_muj->CurrentValue = $comunidad->com_muj->FormValue;
		$comunidad->com_viv->CurrentValue = $comunidad->com_viv->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $comunidad;
		$sFilter = $comunidad->KeyFilter();

		// Call Row Selecting event
		$comunidad->Row_Selecting($sFilter);

		// Load SQL based on filter
		$comunidad->CurrentFilter = $sFilter;
		$sSql = $comunidad->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$comunidad->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $comunidad;
		$comunidad->com_dep_cod->setDbValue($rs->fields('com_dep_cod'));
		$comunidad->com_prv_cod->setDbValue($rs->fields('com_prv_cod'));
		$comunidad->com_mun_cod->setDbValue($rs->fields('com_mun_cod'));
		$comunidad->com_cor->setDbValue($rs->fields('com_cor'));
		$comunidad->com_cod->setDbValue($rs->fields('com_cod'));
		$comunidad->com_nom->setDbValue($rs->fields('com_nom'));
		$comunidad->com_clo->setDbValue($rs->fields('com_clo'));
		$comunidad->com_pob->setDbValue($rs->fields('com_pob'));
		$comunidad->com_hom->setDbValue($rs->fields('com_hom'));
		$comunidad->com_muj->setDbValue($rs->fields('com_muj'));
		$comunidad->com_viv->setDbValue($rs->fields('com_viv'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $comunidad;

		// Initialize URLs
		// Call Row_Rendering event

		$comunidad->Row_Rendering();

		// Common render codes for all row types
		// com_dep_cod

		$comunidad->com_dep_cod->CellCssStyle = ""; $comunidad->com_dep_cod->CellCssClass = "";
		$comunidad->com_dep_cod->CellAttrs = array(); $comunidad->com_dep_cod->ViewAttrs = array(); $comunidad->com_dep_cod->EditAttrs = array();

		// com_prv_cod
		$comunidad->com_prv_cod->CellCssStyle = ""; $comunidad->com_prv_cod->CellCssClass = "";
		$comunidad->com_prv_cod->CellAttrs = array(); $comunidad->com_prv_cod->ViewAttrs = array(); $comunidad->com_prv_cod->EditAttrs = array();

		// com_mun_cod
		$comunidad->com_mun_cod->CellCssStyle = ""; $comunidad->com_mun_cod->CellCssClass = "";
		$comunidad->com_mun_cod->CellAttrs = array(); $comunidad->com_mun_cod->ViewAttrs = array(); $comunidad->com_mun_cod->EditAttrs = array();

		// com_cor
		$comunidad->com_cor->CellCssStyle = ""; $comunidad->com_cor->CellCssClass = "";
		$comunidad->com_cor->CellAttrs = array(); $comunidad->com_cor->ViewAttrs = array(); $comunidad->com_cor->EditAttrs = array();

		// com_cod
		$comunidad->com_cod->CellCssStyle = ""; $comunidad->com_cod->CellCssClass = "";
		$comunidad->com_cod->CellAttrs = array(); $comunidad->com_cod->ViewAttrs = array(); $comunidad->com_cod->EditAttrs = array();

		// com_nom
		$comunidad->com_nom->CellCssStyle = ""; $comunidad->com_nom->CellCssClass = "";
		$comunidad->com_nom->CellAttrs = array(); $comunidad->com_nom->ViewAttrs = array(); $comunidad->com_nom->EditAttrs = array();

		// com_clo
		$comunidad->com_clo->CellCssStyle = ""; $comunidad->com_clo->CellCssClass = "";
		$comunidad->com_clo->CellAttrs = array(); $comunidad->com_clo->ViewAttrs = array(); $comunidad->com_clo->EditAttrs = array();

		// com_pob
		$comunidad->com_pob->CellCssStyle = ""; $comunidad->com_pob->CellCssClass = "";
		$comunidad->com_pob->CellAttrs = array(); $comunidad->com_pob->ViewAttrs = array(); $comunidad->com_pob->EditAttrs = array();

		// com_hom
		$comunidad->com_hom->CellCssStyle = ""; $comunidad->com_hom->CellCssClass = "";
		$comunidad->com_hom->CellAttrs = array(); $comunidad->com_hom->ViewAttrs = array(); $comunidad->com_hom->EditAttrs = array();

		// com_muj
		$comunidad->com_muj->CellCssStyle = ""; $comunidad->com_muj->CellCssClass = "";
		$comunidad->com_muj->CellAttrs = array(); $comunidad->com_muj->ViewAttrs = array(); $comunidad->com_muj->EditAttrs = array();

		// com_viv
		$comunidad->com_viv->CellCssStyle = ""; $comunidad->com_viv->CellCssClass = "";
		$comunidad->com_viv->CellAttrs = array(); $comunidad->com_viv->ViewAttrs = array(); $comunidad->com_viv->EditAttrs = array();
		if ($comunidad->RowType == EW_ROWTYPE_VIEW) { // View row

			// com_dep_cod
			if (strval($comunidad->com_dep_cod->CurrentValue) <> "") {
				$sFilterWrk = "`dep_cod` = " . ew_AdjustSql($comunidad->com_dep_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `dep_nom` FROM `departamento`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$comunidad->com_dep_cod->ViewValue = $rswrk->fields('dep_nom');
					$rswrk->Close();
				} else {
					$comunidad->com_dep_cod->ViewValue = $comunidad->com_dep_cod->CurrentValue;
				}
			} else {
				$comunidad->com_dep_cod->ViewValue = NULL;
			}
			$comunidad->com_dep_cod->CssStyle = "";
			$comunidad->com_dep_cod->CssClass = "";
			$comunidad->com_dep_cod->ViewCustomAttributes = "";

			// com_prv_cod
			if (strval($comunidad->com_prv_cod->CurrentValue) <> "") {
				$sFilterWrk = "`prv_cod` = '" . ew_AdjustSql($comunidad->com_prv_cod->CurrentValue) . "'";
			$sSqlWrk = "SELECT `prv_nom` FROM `provincia`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$comunidad->com_prv_cod->ViewValue = $rswrk->fields('prv_nom');
					$rswrk->Close();
				} else {
					$comunidad->com_prv_cod->ViewValue = $comunidad->com_prv_cod->CurrentValue;
				}
			} else {
				$comunidad->com_prv_cod->ViewValue = NULL;
			}
			$comunidad->com_prv_cod->CssStyle = "";
			$comunidad->com_prv_cod->CssClass = "";
			$comunidad->com_prv_cod->ViewCustomAttributes = "";

			// com_mun_cod
			if (strval($comunidad->com_mun_cod->CurrentValue) <> "") {
				$sFilterWrk = "`mun_cod` = '" . ew_AdjustSql($comunidad->com_mun_cod->CurrentValue) . "'";
			$sSqlWrk = "SELECT `mun_nom` FROM `municipio`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$comunidad->com_mun_cod->ViewValue = $rswrk->fields('mun_nom');
					$rswrk->Close();
				} else {
					$comunidad->com_mun_cod->ViewValue = $comunidad->com_mun_cod->CurrentValue;
				}
			} else {
				$comunidad->com_mun_cod->ViewValue = NULL;
			}
			$comunidad->com_mun_cod->CssStyle = "";
			$comunidad->com_mun_cod->CssClass = "";
			$comunidad->com_mun_cod->ViewCustomAttributes = "";

			// com_cor
			$comunidad->com_cor->ViewValue = $comunidad->com_cor->CurrentValue;
			$comunidad->com_cor->CssStyle = "";
			$comunidad->com_cor->CssClass = "";
			$comunidad->com_cor->ViewCustomAttributes = "";

			// com_cod
			$comunidad->com_cod->ViewValue = $comunidad->com_cod->CurrentValue;
			$comunidad->com_cod->CssStyle = "";
			$comunidad->com_cod->CssClass = "";
			$comunidad->com_cod->ViewCustomAttributes = "";

			// com_nom
			$comunidad->com_nom->ViewValue = $comunidad->com_nom->CurrentValue;
			$comunidad->com_nom->CssStyle = "";
			$comunidad->com_nom->CssClass = "";
			$comunidad->com_nom->ViewCustomAttributes = "";

			// com_clo
			$comunidad->com_clo->ViewValue = $comunidad->com_clo->CurrentValue;
			$comunidad->com_clo->CssStyle = "";
			$comunidad->com_clo->CssClass = "";
			$comunidad->com_clo->ViewCustomAttributes = "";

			// com_pob
			$comunidad->com_pob->ViewValue = $comunidad->com_pob->CurrentValue;
			$comunidad->com_pob->CssStyle = "";
			$comunidad->com_pob->CssClass = "";
			$comunidad->com_pob->ViewCustomAttributes = "";

			// com_hom
			$comunidad->com_hom->ViewValue = $comunidad->com_hom->CurrentValue;
			$comunidad->com_hom->CssStyle = "";
			$comunidad->com_hom->CssClass = "";
			$comunidad->com_hom->ViewCustomAttributes = "";

			// com_muj
			$comunidad->com_muj->ViewValue = $comunidad->com_muj->CurrentValue;
			$comunidad->com_muj->CssStyle = "";
			$comunidad->com_muj->CssClass = "";
			$comunidad->com_muj->ViewCustomAttributes = "";

			// com_viv
			$comunidad->com_viv->ViewValue = $comunidad->com_viv->CurrentValue;
			$comunidad->com_viv->CssStyle = "";
			$comunidad->com_viv->CssClass = "";
			$comunidad->com_viv->ViewCustomAttributes = "";

			// com_dep_cod
			$comunidad->com_dep_cod->HrefValue = "";
			$comunidad->com_dep_cod->TooltipValue = "";

			// com_prv_cod
			$comunidad->com_prv_cod->HrefValue = "";
			$comunidad->com_prv_cod->TooltipValue = "";

			// com_mun_cod
			$comunidad->com_mun_cod->HrefValue = "";
			$comunidad->com_mun_cod->TooltipValue = "";

			// com_cor
			$comunidad->com_cor->HrefValue = "";
			$comunidad->com_cor->TooltipValue = "";

			// com_cod
			$comunidad->com_cod->HrefValue = "";
			$comunidad->com_cod->TooltipValue = "";

			// com_nom
			$comunidad->com_nom->HrefValue = "";
			$comunidad->com_nom->TooltipValue = "";

			// com_clo
			$comunidad->com_clo->HrefValue = "";
			$comunidad->com_clo->TooltipValue = "";

			// com_pob
			$comunidad->com_pob->HrefValue = "";
			$comunidad->com_pob->TooltipValue = "";

			// com_hom
			$comunidad->com_hom->HrefValue = "";
			$comunidad->com_hom->TooltipValue = "";

			// com_muj
			$comunidad->com_muj->HrefValue = "";
			$comunidad->com_muj->TooltipValue = "";

			// com_viv
			$comunidad->com_viv->HrefValue = "";
			$comunidad->com_viv->TooltipValue = "";
		} elseif ($comunidad->RowType == EW_ROWTYPE_ADD) { // Add row

			// com_dep_cod
			$comunidad->com_dep_cod->EditCustomAttributes = "";
			if (trim(strval($comunidad->com_dep_cod->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`dep_cod` = " . ew_AdjustSql($comunidad->com_dep_cod->CurrentValue) . "";
			}
			$sSqlWrk = "SELECT `dep_cod`, `dep_nom`, '' AS Disp2Fld, '' AS SelectFilterFld FROM `departamento`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = $conn->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect")));
			$comunidad->com_dep_cod->EditValue = $arwrk;

			// com_prv_cod
			$comunidad->com_prv_cod->EditCustomAttributes = "";
			if (trim(strval($comunidad->com_prv_cod->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`prv_cod` = '" . ew_AdjustSql($comunidad->com_prv_cod->CurrentValue) . "'";
			}
			$sSqlWrk = "SELECT `prv_cod`, `prv_nom`, '' AS Disp2Fld, `prv_dep_cod` FROM `provincia`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = $conn->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect"), ""));
			$comunidad->com_prv_cod->EditValue = $arwrk;

			// com_mun_cod
			$comunidad->com_mun_cod->EditCustomAttributes = "";
			if (trim(strval($comunidad->com_mun_cod->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`mun_cod` = '" . ew_AdjustSql($comunidad->com_mun_cod->CurrentValue) . "'";
			}
			$sSqlWrk = "SELECT `mun_cod`, `mun_nom`, '' AS Disp2Fld, `mun_prv_cod` FROM `municipio`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = $conn->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect"), ""));
			$comunidad->com_mun_cod->EditValue = $arwrk;

			// com_cor
			$comunidad->com_cor->EditCustomAttributes = "";
			$comunidad->com_cor->EditValue = ew_HtmlEncode($comunidad->com_cor->CurrentValue);

			// com_cod
			$comunidad->com_cod->EditCustomAttributes = "";
			$comunidad->com_cod->EditValue = ew_HtmlEncode($comunidad->com_cod->CurrentValue);

			// com_nom
			$comunidad->com_nom->EditCustomAttributes = "";
			$comunidad->com_nom->EditValue = ew_HtmlEncode($comunidad->com_nom->CurrentValue);

			// com_clo
			$comunidad->com_clo->EditCustomAttributes = "";
			$comunidad->com_clo->EditValue = ew_HtmlEncode($comunidad->com_clo->CurrentValue);

			// com_pob
			$comunidad->com_pob->EditCustomAttributes = "";
			$comunidad->com_pob->EditValue = ew_HtmlEncode($comunidad->com_pob->CurrentValue);

			// com_hom
			$comunidad->com_hom->EditCustomAttributes = "";
			$comunidad->com_hom->EditValue = ew_HtmlEncode($comunidad->com_hom->CurrentValue);

			// com_muj
			$comunidad->com_muj->EditCustomAttributes = "";
			$comunidad->com_muj->EditValue = ew_HtmlEncode($comunidad->com_muj->CurrentValue);

			// com_viv
			$comunidad->com_viv->EditCustomAttributes = "";
			$comunidad->com_viv->EditValue = ew_HtmlEncode($comunidad->com_viv->CurrentValue);
		}

		// Call Row Rendered event
		if ($comunidad->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$comunidad->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $comunidad;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($comunidad->com_dep_cod->FormValue) && $comunidad->com_dep_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $comunidad->com_dep_cod->FldCaption();
		}
		if (!is_null($comunidad->com_prv_cod->FormValue) && $comunidad->com_prv_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $comunidad->com_prv_cod->FldCaption();
		}
		if (!is_null($comunidad->com_mun_cod->FormValue) && $comunidad->com_mun_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $comunidad->com_mun_cod->FldCaption();
		}
		if (!is_null($comunidad->com_cod->FormValue) && $comunidad->com_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $comunidad->com_cod->FldCaption();
		}
		if (!ew_CheckInteger($comunidad->com_pob->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $comunidad->com_pob->FldErrMsg();
		}
		if (!ew_CheckInteger($comunidad->com_hom->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $comunidad->com_hom->FldErrMsg();
		}
		if (!ew_CheckInteger($comunidad->com_muj->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $comunidad->com_muj->FldErrMsg();
		}
		if (!ew_CheckInteger($comunidad->com_viv->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $comunidad->com_viv->FldErrMsg();
		}

		// Return validate result
		$ValidateForm = ($gsFormError == "");

		// Call Form_CustomValidate event
		$sFormCustomError = "";
		$ValidateForm = $ValidateForm && $this->Form_CustomValidate($sFormCustomError);
		if ($sFormCustomError <> "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $sFormCustomError;
		}
		return $ValidateForm;
	}

	// Add record
	function AddRow() {
		global $conn, $Language, $Security, $comunidad;

		// Check if key value entered
		if ($comunidad->com_dep_cod->CurrentValue == "") {
			$this->setMessage($Language->Phrase("InvalidKeyValue"));
			return FALSE;
		}

		// Check if key value entered
		if ($comunidad->com_prv_cod->CurrentValue == "") {
			$this->setMessage($Language->Phrase("InvalidKeyValue"));
			return FALSE;
		}

		// Check if key value entered
		if ($comunidad->com_mun_cod->CurrentValue == "") {
			$this->setMessage($Language->Phrase("InvalidKeyValue"));
			return FALSE;
		}

		// Check if key value entered
		if ($comunidad->com_cod->CurrentValue == "") {
			$this->setMessage($Language->Phrase("InvalidKeyValue"));
			return FALSE;
		}

		// Check for duplicate key
		$bCheckKey = TRUE;
		$sFilter = $comunidad->KeyFilter();
		if ($bCheckKey) {
			$rsChk = $comunidad->LoadRs($sFilter);
			if ($rsChk && !$rsChk->EOF) {
				$sKeyErrMsg = str_replace("%f", $sFilter, $Language->Phrase("DupKey"));
				$this->setMessage($sKeyErrMsg);
				$rsChk->Close();
				return FALSE;
			}
		}
		$rsnew = array();

		// com_dep_cod
		$comunidad->com_dep_cod->SetDbValueDef($rsnew, $comunidad->com_dep_cod->CurrentValue, 0, FALSE);

		// com_prv_cod
		$comunidad->com_prv_cod->SetDbValueDef($rsnew, $comunidad->com_prv_cod->CurrentValue, "", FALSE);

		// com_mun_cod
		$comunidad->com_mun_cod->SetDbValueDef($rsnew, $comunidad->com_mun_cod->CurrentValue, "", FALSE);

		// com_cor
		$comunidad->com_cor->SetDbValueDef($rsnew, $comunidad->com_cor->CurrentValue, NULL, FALSE);

		// com_cod
		$comunidad->com_cod->SetDbValueDef($rsnew, $comunidad->com_cod->CurrentValue, "", FALSE);

		// com_nom
		$comunidad->com_nom->SetDbValueDef($rsnew, $comunidad->com_nom->CurrentValue, NULL, FALSE);

		// com_clo
		$comunidad->com_clo->SetDbValueDef($rsnew, $comunidad->com_clo->CurrentValue, NULL, FALSE);

		// com_pob
		$comunidad->com_pob->SetDbValueDef($rsnew, $comunidad->com_pob->CurrentValue, NULL, FALSE);

		// com_hom
		$comunidad->com_hom->SetDbValueDef($rsnew, $comunidad->com_hom->CurrentValue, NULL, FALSE);

		// com_muj
		$comunidad->com_muj->SetDbValueDef($rsnew, $comunidad->com_muj->CurrentValue, NULL, FALSE);

		// com_viv
		$comunidad->com_viv->SetDbValueDef($rsnew, $comunidad->com_viv->CurrentValue, NULL, FALSE);

		// Call Row Inserting event
		$bInsertRow = $comunidad->Row_Inserting($rsnew);
		if ($bInsertRow) {
			$conn->raiseErrorFn = 'ew_ErrorFn';
			$AddRow = $conn->Execute($comunidad->InsertSQL($rsnew));
			$conn->raiseErrorFn = '';
		} else {
			if ($comunidad->CancelMessage <> "") {
				$this->setMessage($comunidad->CancelMessage);
				$comunidad->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("InsertCancelled"));
			}
			$AddRow = FALSE;
		}
		if ($AddRow) {

			// Call Row Inserted event
			$comunidad->Row_Inserted($rsnew);
		}
		return $AddRow;
	}

	// Page Load event
	function Page_Load() {

		//echo "Page Load";
	}

	// Page Unload event
	function Page_Unload() {

		//echo "Page Unload";
	}

	// Page Redirecting event
	function Page_Redirecting(&$url) {

		// Example:
		//$url = "your URL";

	}

	// Message Showing event
	function Message_Showing(&$msg) {

		// Example:
		//$msg = "your new message";

	}

	// Form Custom Validate event
	function Form_CustomValidate(&$CustomError) {

		// Return error message in CustomError
		return TRUE;
	}
}
?>
