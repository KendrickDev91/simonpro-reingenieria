<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "municipioinfo.php" ?>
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
$municipio_add = new cmunicipio_add();
$Page =& $municipio_add;

// Page init
$municipio_add->Page_Init();

// Page main
$municipio_add->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var municipio_add = new ew_Page("municipio_add");

// page properties
municipio_add.PageID = "add"; // page ID
municipio_add.FormID = "fmunicipioadd"; // form ID
var EW_PAGE_ID = municipio_add.PageID; // for backward compatibility

// extend page with ValidateForm function
municipio_add.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_mun_dep_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($municipio->mun_dep_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_mun_prv_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($municipio->mun_prv_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_mun_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($municipio->mun_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_mun_pob"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($municipio->mun_pob->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_mun_hom"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($municipio->mun_hom->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_mun_muj"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($municipio->mun_muj->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_mun_viv"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($municipio->mun_viv->FldErrMsg()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
municipio_add.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
municipio_add.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
municipio_add.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Add") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $municipio->TableCaption() ?><br><br>
<a href="<?php echo $municipio->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$municipio_add->ShowMessage();
?>
<form name="fmunicipioadd" id="fmunicipioadd" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return municipio_add.ValidateForm(this);">
<p>
<input type="hidden" name="t" id="t" value="municipio">
<input type="hidden" name="a_add" id="a_add" value="A">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($municipio->mun_dep_cod->Visible) { // mun_dep_cod ?>
	<tr<?php echo $municipio->mun_dep_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $municipio->mun_dep_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $municipio->mun_dep_cod->CellAttributes() ?>><span id="el_mun_dep_cod">
<?php $municipio->mun_dep_cod->EditAttrs["onchange"] = "ew_UpdateOpt('x_mun_prv_cod','x_mun_dep_cod',true); " . @$municipio->mun_dep_cod->EditAttrs["onchange"]; ?>
<select id="x_mun_dep_cod" name="x_mun_dep_cod" title="<?php echo $municipio->mun_dep_cod->FldTitle() ?>"<?php echo $municipio->mun_dep_cod->EditAttributes() ?>>
<?php
if (is_array($municipio->mun_dep_cod->EditValue)) {
	$arwrk = $municipio->mun_dep_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($municipio->mun_dep_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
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
</span><?php echo $municipio->mun_dep_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($municipio->mun_prv_cod->Visible) { // mun_prv_cod ?>
	<tr<?php echo $municipio->mun_prv_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $municipio->mun_prv_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $municipio->mun_prv_cod->CellAttributes() ?>><span id="el_mun_prv_cod">
<select id="x_mun_prv_cod" name="x_mun_prv_cod" title="<?php echo $municipio->mun_prv_cod->FldTitle() ?>"<?php echo $municipio->mun_prv_cod->EditAttributes() ?>>
<?php
if (is_array($municipio->mun_prv_cod->EditValue)) {
	$arwrk = $municipio->mun_prv_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($municipio->mun_prv_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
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
<input type="hidden" name="s_x_mun_prv_cod" id="s_x_mun_prv_cod" value="<?php echo $sSqlWrk; ?>">
<input type="hidden" name="lft_x_mun_prv_cod" id="lft_x_mun_prv_cod" value="1">
</span><?php echo $municipio->mun_prv_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($municipio->mun_cod->Visible) { // mun_cod ?>
	<tr<?php echo $municipio->mun_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $municipio->mun_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $municipio->mun_cod->CellAttributes() ?>><span id="el_mun_cod">
<input type="text" name="x_mun_cod" id="x_mun_cod" title="<?php echo $municipio->mun_cod->FldTitle() ?>" size="30" maxlength="40" value="<?php echo $municipio->mun_cod->EditValue ?>"<?php echo $municipio->mun_cod->EditAttributes() ?>>
</span><?php echo $municipio->mun_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($municipio->mun_nom->Visible) { // mun_nom ?>
	<tr<?php echo $municipio->mun_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $municipio->mun_nom->FldCaption() ?></td>
		<td<?php echo $municipio->mun_nom->CellAttributes() ?>><span id="el_mun_nom">
<input type="text" name="x_mun_nom" id="x_mun_nom" title="<?php echo $municipio->mun_nom->FldTitle() ?>" size="30" maxlength="60" value="<?php echo $municipio->mun_nom->EditValue ?>"<?php echo $municipio->mun_nom->EditAttributes() ?>>
</span><?php echo $municipio->mun_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($municipio->mun_pob->Visible) { // mun_pob ?>
	<tr<?php echo $municipio->mun_pob->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $municipio->mun_pob->FldCaption() ?></td>
		<td<?php echo $municipio->mun_pob->CellAttributes() ?>><span id="el_mun_pob">
<input type="text" name="x_mun_pob" id="x_mun_pob" title="<?php echo $municipio->mun_pob->FldTitle() ?>" size="30" value="<?php echo $municipio->mun_pob->EditValue ?>"<?php echo $municipio->mun_pob->EditAttributes() ?>>
</span><?php echo $municipio->mun_pob->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($municipio->mun_hom->Visible) { // mun_hom ?>
	<tr<?php echo $municipio->mun_hom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $municipio->mun_hom->FldCaption() ?></td>
		<td<?php echo $municipio->mun_hom->CellAttributes() ?>><span id="el_mun_hom">
<input type="text" name="x_mun_hom" id="x_mun_hom" title="<?php echo $municipio->mun_hom->FldTitle() ?>" size="30" value="<?php echo $municipio->mun_hom->EditValue ?>"<?php echo $municipio->mun_hom->EditAttributes() ?>>
</span><?php echo $municipio->mun_hom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($municipio->mun_muj->Visible) { // mun_muj ?>
	<tr<?php echo $municipio->mun_muj->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $municipio->mun_muj->FldCaption() ?></td>
		<td<?php echo $municipio->mun_muj->CellAttributes() ?>><span id="el_mun_muj">
<input type="text" name="x_mun_muj" id="x_mun_muj" title="<?php echo $municipio->mun_muj->FldTitle() ?>" size="30" value="<?php echo $municipio->mun_muj->EditValue ?>"<?php echo $municipio->mun_muj->EditAttributes() ?>>
</span><?php echo $municipio->mun_muj->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($municipio->mun_viv->Visible) { // mun_viv ?>
	<tr<?php echo $municipio->mun_viv->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $municipio->mun_viv->FldCaption() ?></td>
		<td<?php echo $municipio->mun_viv->CellAttributes() ?>><span id="el_mun_viv">
<input type="text" name="x_mun_viv" id="x_mun_viv" title="<?php echo $municipio->mun_viv->FldTitle() ?>" size="30" value="<?php echo $municipio->mun_viv->EditValue ?>"<?php echo $municipio->mun_viv->EditAttributes() ?>>
</span><?php echo $municipio->mun_viv->CustomMsg ?></td>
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
ew_UpdateOpts([['x_mun_prv_cod','x_mun_dep_cod',false]]);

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
$municipio_add->Page_Terminate();
?>
<?php

//
// Page class
//
class cmunicipio_add {

	// Page ID
	var $PageID = 'add';

	// Table name
	var $TableName = 'municipio';

	// Page object name
	var $PageObjName = 'municipio_add';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $municipio;
		if ($municipio->UseTokenInUrl) $PageUrl .= "t=" . $municipio->TableVar . "&"; // Add page token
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
		global $objForm, $municipio;
		if ($municipio->UseTokenInUrl) {
			if ($objForm)
				return ($municipio->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($municipio->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cmunicipio_add() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (municipio)
		$GLOBALS["municipio"] = new cmunicipio();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'add', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'municipio', TRUE);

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
		global $municipio;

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
		global $objForm, $Language, $gsFormError, $municipio;

		// Load key values from QueryString
		$bCopy = TRUE;
		if (@$_GET["mun_dep_cod"] != "") {
		  $municipio->mun_dep_cod->setQueryStringValue($_GET["mun_dep_cod"]);
		} else {
		  $bCopy = FALSE;
		}
		if (@$_GET["mun_prv_cod"] != "") {
		  $municipio->mun_prv_cod->setQueryStringValue($_GET["mun_prv_cod"]);
		} else {
		  $bCopy = FALSE;
		}
		if (@$_GET["mun_cod"] != "") {
		  $municipio->mun_cod->setQueryStringValue($_GET["mun_cod"]);
		} else {
		  $bCopy = FALSE;
		}

		// Process form if post back
		if (@$_POST["a_add"] <> "") {
		   $municipio->CurrentAction = $_POST["a_add"]; // Get form action
		  $this->LoadFormValues(); // Load form values

			// Validate form
			if (!$this->ValidateForm()) {
				$municipio->CurrentAction = "I"; // Form error, reset action
				$this->setMessage($gsFormError);
			}
		} else { // Not post back
		  if ($bCopy) {
		    $municipio->CurrentAction = "C"; // Copy record
		  } else {
		    $municipio->CurrentAction = "I"; // Display blank record
		    $this->LoadDefaultValues(); // Load default values
		  }
		}

		// Perform action based on action code
		switch ($municipio->CurrentAction) {
		  case "I": // Blank record, no action required
				break;
		  case "C": // Copy an existing record
		   if (!$this->LoadRow()) { // Load record based on key
		      $this->setMessage($Language->Phrase("NoRecord")); // No record found
		      $this->Page_Terminate("municipiolist.php"); // No matching record, return to list
		    }
				break;
		  case "A": // ' Add new record
				$municipio->SendEmail = TRUE; // Send email on add success
		    if ($this->AddRow()) { // Add successful
		      $this->setMessage($Language->Phrase("AddSuccess")); // Set up success message
					$sReturnUrl = $municipio->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Clean up and return
		    } else {
		      $this->RestoreFormValues(); // Add failed, restore form values
		    }
		}

		// Render row based on row type
		$municipio->RowType = EW_ROWTYPE_ADD;  // Render add type

		// Render row
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $municipio;

		// Get upload data
	}

	// Load default values
	function LoadDefaultValues() {
		global $municipio;
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $municipio;
		$municipio->mun_dep_cod->setFormValue($objForm->GetValue("x_mun_dep_cod"));
		$municipio->mun_prv_cod->setFormValue($objForm->GetValue("x_mun_prv_cod"));
		$municipio->mun_cod->setFormValue($objForm->GetValue("x_mun_cod"));
		$municipio->mun_nom->setFormValue($objForm->GetValue("x_mun_nom"));
		$municipio->mun_pob->setFormValue($objForm->GetValue("x_mun_pob"));
		$municipio->mun_hom->setFormValue($objForm->GetValue("x_mun_hom"));
		$municipio->mun_muj->setFormValue($objForm->GetValue("x_mun_muj"));
		$municipio->mun_viv->setFormValue($objForm->GetValue("x_mun_viv"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $municipio;
		$municipio->mun_dep_cod->CurrentValue = $municipio->mun_dep_cod->FormValue;
		$municipio->mun_prv_cod->CurrentValue = $municipio->mun_prv_cod->FormValue;
		$municipio->mun_cod->CurrentValue = $municipio->mun_cod->FormValue;
		$municipio->mun_nom->CurrentValue = $municipio->mun_nom->FormValue;
		$municipio->mun_pob->CurrentValue = $municipio->mun_pob->FormValue;
		$municipio->mun_hom->CurrentValue = $municipio->mun_hom->FormValue;
		$municipio->mun_muj->CurrentValue = $municipio->mun_muj->FormValue;
		$municipio->mun_viv->CurrentValue = $municipio->mun_viv->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $municipio;
		$sFilter = $municipio->KeyFilter();

		// Call Row Selecting event
		$municipio->Row_Selecting($sFilter);

		// Load SQL based on filter
		$municipio->CurrentFilter = $sFilter;
		$sSql = $municipio->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$municipio->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $municipio;
		$municipio->mun_dep_cod->setDbValue($rs->fields('mun_dep_cod'));
		$municipio->mun_prv_cod->setDbValue($rs->fields('mun_prv_cod'));
		$municipio->mun_cod->setDbValue($rs->fields('mun_cod'));
		$municipio->mun_nom->setDbValue($rs->fields('mun_nom'));
		$municipio->mun_pob->setDbValue($rs->fields('mun_pob'));
		$municipio->mun_hom->setDbValue($rs->fields('mun_hom'));
		$municipio->mun_muj->setDbValue($rs->fields('mun_muj'));
		$municipio->mun_viv->setDbValue($rs->fields('mun_viv'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $municipio;

		// Initialize URLs
		// Call Row_Rendering event

		$municipio->Row_Rendering();

		// Common render codes for all row types
		// mun_dep_cod

		$municipio->mun_dep_cod->CellCssStyle = ""; $municipio->mun_dep_cod->CellCssClass = "";
		$municipio->mun_dep_cod->CellAttrs = array(); $municipio->mun_dep_cod->ViewAttrs = array(); $municipio->mun_dep_cod->EditAttrs = array();

		// mun_prv_cod
		$municipio->mun_prv_cod->CellCssStyle = ""; $municipio->mun_prv_cod->CellCssClass = "";
		$municipio->mun_prv_cod->CellAttrs = array(); $municipio->mun_prv_cod->ViewAttrs = array(); $municipio->mun_prv_cod->EditAttrs = array();

		// mun_cod
		$municipio->mun_cod->CellCssStyle = ""; $municipio->mun_cod->CellCssClass = "";
		$municipio->mun_cod->CellAttrs = array(); $municipio->mun_cod->ViewAttrs = array(); $municipio->mun_cod->EditAttrs = array();

		// mun_nom
		$municipio->mun_nom->CellCssStyle = ""; $municipio->mun_nom->CellCssClass = "";
		$municipio->mun_nom->CellAttrs = array(); $municipio->mun_nom->ViewAttrs = array(); $municipio->mun_nom->EditAttrs = array();

		// mun_pob
		$municipio->mun_pob->CellCssStyle = ""; $municipio->mun_pob->CellCssClass = "";
		$municipio->mun_pob->CellAttrs = array(); $municipio->mun_pob->ViewAttrs = array(); $municipio->mun_pob->EditAttrs = array();

		// mun_hom
		$municipio->mun_hom->CellCssStyle = ""; $municipio->mun_hom->CellCssClass = "";
		$municipio->mun_hom->CellAttrs = array(); $municipio->mun_hom->ViewAttrs = array(); $municipio->mun_hom->EditAttrs = array();

		// mun_muj
		$municipio->mun_muj->CellCssStyle = ""; $municipio->mun_muj->CellCssClass = "";
		$municipio->mun_muj->CellAttrs = array(); $municipio->mun_muj->ViewAttrs = array(); $municipio->mun_muj->EditAttrs = array();

		// mun_viv
		$municipio->mun_viv->CellCssStyle = ""; $municipio->mun_viv->CellCssClass = "";
		$municipio->mun_viv->CellAttrs = array(); $municipio->mun_viv->ViewAttrs = array(); $municipio->mun_viv->EditAttrs = array();
		if ($municipio->RowType == EW_ROWTYPE_VIEW) { // View row

			// mun_dep_cod
			if (strval($municipio->mun_dep_cod->CurrentValue) <> "") {
				$sFilterWrk = "`dep_cod` = " . ew_AdjustSql($municipio->mun_dep_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `dep_nom` FROM `departamento`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$municipio->mun_dep_cod->ViewValue = $rswrk->fields('dep_nom');
					$rswrk->Close();
				} else {
					$municipio->mun_dep_cod->ViewValue = $municipio->mun_dep_cod->CurrentValue;
				}
			} else {
				$municipio->mun_dep_cod->ViewValue = NULL;
			}
			$municipio->mun_dep_cod->CssStyle = "";
			$municipio->mun_dep_cod->CssClass = "";
			$municipio->mun_dep_cod->ViewCustomAttributes = "";

			// mun_prv_cod
			if (strval($municipio->mun_prv_cod->CurrentValue) <> "") {
				$sFilterWrk = "`prv_cod` = '" . ew_AdjustSql($municipio->mun_prv_cod->CurrentValue) . "'";
			$sSqlWrk = "SELECT `prv_nom` FROM `provincia`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$municipio->mun_prv_cod->ViewValue = $rswrk->fields('prv_nom');
					$rswrk->Close();
				} else {
					$municipio->mun_prv_cod->ViewValue = $municipio->mun_prv_cod->CurrentValue;
				}
			} else {
				$municipio->mun_prv_cod->ViewValue = NULL;
			}
			$municipio->mun_prv_cod->CssStyle = "";
			$municipio->mun_prv_cod->CssClass = "";
			$municipio->mun_prv_cod->ViewCustomAttributes = "";

			// mun_cod
			$municipio->mun_cod->ViewValue = $municipio->mun_cod->CurrentValue;
			$municipio->mun_cod->CssStyle = "";
			$municipio->mun_cod->CssClass = "";
			$municipio->mun_cod->ViewCustomAttributes = "";

			// mun_nom
			$municipio->mun_nom->ViewValue = $municipio->mun_nom->CurrentValue;
			$municipio->mun_nom->CssStyle = "";
			$municipio->mun_nom->CssClass = "";
			$municipio->mun_nom->ViewCustomAttributes = "";

			// mun_pob
			$municipio->mun_pob->ViewValue = $municipio->mun_pob->CurrentValue;
			$municipio->mun_pob->CssStyle = "";
			$municipio->mun_pob->CssClass = "";
			$municipio->mun_pob->ViewCustomAttributes = "";

			// mun_hom
			$municipio->mun_hom->ViewValue = $municipio->mun_hom->CurrentValue;
			$municipio->mun_hom->CssStyle = "";
			$municipio->mun_hom->CssClass = "";
			$municipio->mun_hom->ViewCustomAttributes = "";

			// mun_muj
			$municipio->mun_muj->ViewValue = $municipio->mun_muj->CurrentValue;
			$municipio->mun_muj->CssStyle = "";
			$municipio->mun_muj->CssClass = "";
			$municipio->mun_muj->ViewCustomAttributes = "";

			// mun_viv
			$municipio->mun_viv->ViewValue = $municipio->mun_viv->CurrentValue;
			$municipio->mun_viv->CssStyle = "";
			$municipio->mun_viv->CssClass = "";
			$municipio->mun_viv->ViewCustomAttributes = "";

			// mun_dep_cod
			$municipio->mun_dep_cod->HrefValue = "";
			$municipio->mun_dep_cod->TooltipValue = "";

			// mun_prv_cod
			$municipio->mun_prv_cod->HrefValue = "";
			$municipio->mun_prv_cod->TooltipValue = "";

			// mun_cod
			$municipio->mun_cod->HrefValue = "";
			$municipio->mun_cod->TooltipValue = "";

			// mun_nom
			$municipio->mun_nom->HrefValue = "";
			$municipio->mun_nom->TooltipValue = "";

			// mun_pob
			$municipio->mun_pob->HrefValue = "";
			$municipio->mun_pob->TooltipValue = "";

			// mun_hom
			$municipio->mun_hom->HrefValue = "";
			$municipio->mun_hom->TooltipValue = "";

			// mun_muj
			$municipio->mun_muj->HrefValue = "";
			$municipio->mun_muj->TooltipValue = "";

			// mun_viv
			$municipio->mun_viv->HrefValue = "";
			$municipio->mun_viv->TooltipValue = "";
		} elseif ($municipio->RowType == EW_ROWTYPE_ADD) { // Add row

			// mun_dep_cod
			$municipio->mun_dep_cod->EditCustomAttributes = "";
				$sFilterWrk = "";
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
			$municipio->mun_dep_cod->EditValue = $arwrk;

			// mun_prv_cod
			$municipio->mun_prv_cod->EditCustomAttributes = "";
			if (trim(strval($municipio->mun_prv_cod->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`prv_cod` = '" . ew_AdjustSql($municipio->mun_prv_cod->CurrentValue) . "'";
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
			$municipio->mun_prv_cod->EditValue = $arwrk;

			// mun_cod
			$municipio->mun_cod->EditCustomAttributes = "";
			$municipio->mun_cod->EditValue = ew_HtmlEncode($municipio->mun_cod->CurrentValue);

			// mun_nom
			$municipio->mun_nom->EditCustomAttributes = "";
			$municipio->mun_nom->EditValue = ew_HtmlEncode($municipio->mun_nom->CurrentValue);

			// mun_pob
			$municipio->mun_pob->EditCustomAttributes = "";
			$municipio->mun_pob->EditValue = ew_HtmlEncode($municipio->mun_pob->CurrentValue);

			// mun_hom
			$municipio->mun_hom->EditCustomAttributes = "";
			$municipio->mun_hom->EditValue = ew_HtmlEncode($municipio->mun_hom->CurrentValue);

			// mun_muj
			$municipio->mun_muj->EditCustomAttributes = "";
			$municipio->mun_muj->EditValue = ew_HtmlEncode($municipio->mun_muj->CurrentValue);

			// mun_viv
			$municipio->mun_viv->EditCustomAttributes = "";
			$municipio->mun_viv->EditValue = ew_HtmlEncode($municipio->mun_viv->CurrentValue);
		}

		// Call Row Rendered event
		if ($municipio->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$municipio->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $municipio;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($municipio->mun_dep_cod->FormValue) && $municipio->mun_dep_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $municipio->mun_dep_cod->FldCaption();
		}
		if (!is_null($municipio->mun_prv_cod->FormValue) && $municipio->mun_prv_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $municipio->mun_prv_cod->FldCaption();
		}
		if (!is_null($municipio->mun_cod->FormValue) && $municipio->mun_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $municipio->mun_cod->FldCaption();
		}
		if (!ew_CheckInteger($municipio->mun_pob->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $municipio->mun_pob->FldErrMsg();
		}
		if (!ew_CheckInteger($municipio->mun_hom->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $municipio->mun_hom->FldErrMsg();
		}
		if (!ew_CheckInteger($municipio->mun_muj->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $municipio->mun_muj->FldErrMsg();
		}
		if (!ew_CheckInteger($municipio->mun_viv->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $municipio->mun_viv->FldErrMsg();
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
		global $conn, $Language, $Security, $municipio;

		// Check if key value entered
		if ($municipio->mun_dep_cod->CurrentValue == "") {
			$this->setMessage($Language->Phrase("InvalidKeyValue"));
			return FALSE;
		}

		// Check if key value entered
		if ($municipio->mun_prv_cod->CurrentValue == "") {
			$this->setMessage($Language->Phrase("InvalidKeyValue"));
			return FALSE;
		}

		// Check if key value entered
		if ($municipio->mun_cod->CurrentValue == "") {
			$this->setMessage($Language->Phrase("InvalidKeyValue"));
			return FALSE;
		}

		// Check for duplicate key
		$bCheckKey = TRUE;
		$sFilter = $municipio->KeyFilter();
		if ($bCheckKey) {
			$rsChk = $municipio->LoadRs($sFilter);
			if ($rsChk && !$rsChk->EOF) {
				$sKeyErrMsg = str_replace("%f", $sFilter, $Language->Phrase("DupKey"));
				$this->setMessage($sKeyErrMsg);
				$rsChk->Close();
				return FALSE;
			}
		}
		$rsnew = array();

		// mun_dep_cod
		$municipio->mun_dep_cod->SetDbValueDef($rsnew, $municipio->mun_dep_cod->CurrentValue, 0, FALSE);

		// mun_prv_cod
		$municipio->mun_prv_cod->SetDbValueDef($rsnew, $municipio->mun_prv_cod->CurrentValue, "", FALSE);

		// mun_cod
		$municipio->mun_cod->SetDbValueDef($rsnew, $municipio->mun_cod->CurrentValue, "", FALSE);

		// mun_nom
		$municipio->mun_nom->SetDbValueDef($rsnew, $municipio->mun_nom->CurrentValue, NULL, FALSE);

		// mun_pob
		$municipio->mun_pob->SetDbValueDef($rsnew, $municipio->mun_pob->CurrentValue, NULL, FALSE);

		// mun_hom
		$municipio->mun_hom->SetDbValueDef($rsnew, $municipio->mun_hom->CurrentValue, NULL, FALSE);

		// mun_muj
		$municipio->mun_muj->SetDbValueDef($rsnew, $municipio->mun_muj->CurrentValue, NULL, FALSE);

		// mun_viv
		$municipio->mun_viv->SetDbValueDef($rsnew, $municipio->mun_viv->CurrentValue, NULL, FALSE);

		// Call Row Inserting event
		$bInsertRow = $municipio->Row_Inserting($rsnew);
		if ($bInsertRow) {
			$conn->raiseErrorFn = 'ew_ErrorFn';
			$AddRow = $conn->Execute($municipio->InsertSQL($rsnew));
			$conn->raiseErrorFn = '';
		} else {
			if ($municipio->CancelMessage <> "") {
				$this->setMessage($municipio->CancelMessage);
				$municipio->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("InsertCancelled"));
			}
			$AddRow = FALSE;
		}
		if ($AddRow) {

			// Call Row Inserted event
			$municipio->Row_Inserted($rsnew);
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
