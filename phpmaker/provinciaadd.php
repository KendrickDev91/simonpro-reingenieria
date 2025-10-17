<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "provinciainfo.php" ?>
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
$provincia_add = new cprovincia_add();
$Page =& $provincia_add;

// Page init
$provincia_add->Page_Init();

// Page main
$provincia_add->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var provincia_add = new ew_Page("provincia_add");

// page properties
provincia_add.PageID = "add"; // page ID
provincia_add.FormID = "fprovinciaadd"; // form ID
var EW_PAGE_ID = provincia_add.PageID; // for backward compatibility

// extend page with ValidateForm function
provincia_add.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_prv_dep_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($provincia->prv_dep_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_prv_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($provincia->prv_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_prv_pob"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($provincia->prv_pob->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_prv_hom"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($provincia->prv_hom->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_prv_muj"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($provincia->prv_muj->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_prv_viv"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($provincia->prv_viv->FldErrMsg()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
provincia_add.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
provincia_add.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
provincia_add.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Add") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $provincia->TableCaption() ?><br><br>
<a href="<?php echo $provincia->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$provincia_add->ShowMessage();
?>
<form name="fprovinciaadd" id="fprovinciaadd" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return provincia_add.ValidateForm(this);">
<p>
<input type="hidden" name="t" id="t" value="provincia">
<input type="hidden" name="a_add" id="a_add" value="A">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($provincia->prv_dep_cod->Visible) { // prv_dep_cod ?>
	<tr<?php echo $provincia->prv_dep_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $provincia->prv_dep_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $provincia->prv_dep_cod->CellAttributes() ?>><span id="el_prv_dep_cod">
<select id="x_prv_dep_cod" name="x_prv_dep_cod" title="<?php echo $provincia->prv_dep_cod->FldTitle() ?>"<?php echo $provincia->prv_dep_cod->EditAttributes() ?>>
<?php
if (is_array($provincia->prv_dep_cod->EditValue)) {
	$arwrk = $provincia->prv_dep_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($provincia->prv_dep_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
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
</span><?php echo $provincia->prv_dep_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($provincia->prv_cod->Visible) { // prv_cod ?>
	<tr<?php echo $provincia->prv_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $provincia->prv_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $provincia->prv_cod->CellAttributes() ?>><span id="el_prv_cod">
<input type="text" name="x_prv_cod" id="x_prv_cod" title="<?php echo $provincia->prv_cod->FldTitle() ?>" size="30" maxlength="40" value="<?php echo $provincia->prv_cod->EditValue ?>"<?php echo $provincia->prv_cod->EditAttributes() ?>>
</span><?php echo $provincia->prv_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($provincia->prv_nom->Visible) { // prv_nom ?>
	<tr<?php echo $provincia->prv_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $provincia->prv_nom->FldCaption() ?></td>
		<td<?php echo $provincia->prv_nom->CellAttributes() ?>><span id="el_prv_nom">
<input type="text" name="x_prv_nom" id="x_prv_nom" title="<?php echo $provincia->prv_nom->FldTitle() ?>" size="30" maxlength="40" value="<?php echo $provincia->prv_nom->EditValue ?>"<?php echo $provincia->prv_nom->EditAttributes() ?>>
</span><?php echo $provincia->prv_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($provincia->prv_pob->Visible) { // prv_pob ?>
	<tr<?php echo $provincia->prv_pob->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $provincia->prv_pob->FldCaption() ?></td>
		<td<?php echo $provincia->prv_pob->CellAttributes() ?>><span id="el_prv_pob">
<input type="text" name="x_prv_pob" id="x_prv_pob" title="<?php echo $provincia->prv_pob->FldTitle() ?>" size="30" value="<?php echo $provincia->prv_pob->EditValue ?>"<?php echo $provincia->prv_pob->EditAttributes() ?>>
</span><?php echo $provincia->prv_pob->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($provincia->prv_hom->Visible) { // prv_hom ?>
	<tr<?php echo $provincia->prv_hom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $provincia->prv_hom->FldCaption() ?></td>
		<td<?php echo $provincia->prv_hom->CellAttributes() ?>><span id="el_prv_hom">
<input type="text" name="x_prv_hom" id="x_prv_hom" title="<?php echo $provincia->prv_hom->FldTitle() ?>" size="30" value="<?php echo $provincia->prv_hom->EditValue ?>"<?php echo $provincia->prv_hom->EditAttributes() ?>>
</span><?php echo $provincia->prv_hom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($provincia->prv_muj->Visible) { // prv_muj ?>
	<tr<?php echo $provincia->prv_muj->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $provincia->prv_muj->FldCaption() ?></td>
		<td<?php echo $provincia->prv_muj->CellAttributes() ?>><span id="el_prv_muj">
<input type="text" name="x_prv_muj" id="x_prv_muj" title="<?php echo $provincia->prv_muj->FldTitle() ?>" size="30" value="<?php echo $provincia->prv_muj->EditValue ?>"<?php echo $provincia->prv_muj->EditAttributes() ?>>
</span><?php echo $provincia->prv_muj->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($provincia->prv_viv->Visible) { // prv_viv ?>
	<tr<?php echo $provincia->prv_viv->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $provincia->prv_viv->FldCaption() ?></td>
		<td<?php echo $provincia->prv_viv->CellAttributes() ?>><span id="el_prv_viv">
<input type="text" name="x_prv_viv" id="x_prv_viv" title="<?php echo $provincia->prv_viv->FldTitle() ?>" size="30" value="<?php echo $provincia->prv_viv->EditValue ?>"<?php echo $provincia->prv_viv->EditAttributes() ?>>
</span><?php echo $provincia->prv_viv->CustomMsg ?></td>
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

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$provincia_add->Page_Terminate();
?>
<?php

//
// Page class
//
class cprovincia_add {

	// Page ID
	var $PageID = 'add';

	// Table name
	var $TableName = 'provincia';

	// Page object name
	var $PageObjName = 'provincia_add';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $provincia;
		if ($provincia->UseTokenInUrl) $PageUrl .= "t=" . $provincia->TableVar . "&"; // Add page token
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
		global $objForm, $provincia;
		if ($provincia->UseTokenInUrl) {
			if ($objForm)
				return ($provincia->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($provincia->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cprovincia_add() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (provincia)
		$GLOBALS["provincia"] = new cprovincia();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'add', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'provincia', TRUE);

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
		global $provincia;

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
		global $objForm, $Language, $gsFormError, $provincia;

		// Load key values from QueryString
		$bCopy = TRUE;
		if (@$_GET["prv_dep_cod"] != "") {
		  $provincia->prv_dep_cod->setQueryStringValue($_GET["prv_dep_cod"]);
		} else {
		  $bCopy = FALSE;
		}
		if (@$_GET["prv_cod"] != "") {
		  $provincia->prv_cod->setQueryStringValue($_GET["prv_cod"]);
		} else {
		  $bCopy = FALSE;
		}

		// Process form if post back
		if (@$_POST["a_add"] <> "") {
		   $provincia->CurrentAction = $_POST["a_add"]; // Get form action
		  $this->LoadFormValues(); // Load form values

			// Validate form
			if (!$this->ValidateForm()) {
				$provincia->CurrentAction = "I"; // Form error, reset action
				$this->setMessage($gsFormError);
			}
		} else { // Not post back
		  if ($bCopy) {
		    $provincia->CurrentAction = "C"; // Copy record
		  } else {
		    $provincia->CurrentAction = "I"; // Display blank record
		    $this->LoadDefaultValues(); // Load default values
		  }
		}

		// Perform action based on action code
		switch ($provincia->CurrentAction) {
		  case "I": // Blank record, no action required
				break;
		  case "C": // Copy an existing record
		   if (!$this->LoadRow()) { // Load record based on key
		      $this->setMessage($Language->Phrase("NoRecord")); // No record found
		      $this->Page_Terminate("provincialist.php"); // No matching record, return to list
		    }
				break;
		  case "A": // ' Add new record
				$provincia->SendEmail = TRUE; // Send email on add success
		    if ($this->AddRow()) { // Add successful
		      $this->setMessage($Language->Phrase("AddSuccess")); // Set up success message
					$sReturnUrl = $provincia->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Clean up and return
		    } else {
		      $this->RestoreFormValues(); // Add failed, restore form values
		    }
		}

		// Render row based on row type
		$provincia->RowType = EW_ROWTYPE_ADD;  // Render add type

		// Render row
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $provincia;

		// Get upload data
	}

	// Load default values
	function LoadDefaultValues() {
		global $provincia;
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $provincia;
		$provincia->prv_dep_cod->setFormValue($objForm->GetValue("x_prv_dep_cod"));
		$provincia->prv_cod->setFormValue($objForm->GetValue("x_prv_cod"));
		$provincia->prv_nom->setFormValue($objForm->GetValue("x_prv_nom"));
		$provincia->prv_pob->setFormValue($objForm->GetValue("x_prv_pob"));
		$provincia->prv_hom->setFormValue($objForm->GetValue("x_prv_hom"));
		$provincia->prv_muj->setFormValue($objForm->GetValue("x_prv_muj"));
		$provincia->prv_viv->setFormValue($objForm->GetValue("x_prv_viv"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $provincia;
		$provincia->prv_dep_cod->CurrentValue = $provincia->prv_dep_cod->FormValue;
		$provincia->prv_cod->CurrentValue = $provincia->prv_cod->FormValue;
		$provincia->prv_nom->CurrentValue = $provincia->prv_nom->FormValue;
		$provincia->prv_pob->CurrentValue = $provincia->prv_pob->FormValue;
		$provincia->prv_hom->CurrentValue = $provincia->prv_hom->FormValue;
		$provincia->prv_muj->CurrentValue = $provincia->prv_muj->FormValue;
		$provincia->prv_viv->CurrentValue = $provincia->prv_viv->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $provincia;
		$sFilter = $provincia->KeyFilter();

		// Call Row Selecting event
		$provincia->Row_Selecting($sFilter);

		// Load SQL based on filter
		$provincia->CurrentFilter = $sFilter;
		$sSql = $provincia->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$provincia->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $provincia;
		$provincia->prv_dep_cod->setDbValue($rs->fields('prv_dep_cod'));
		$provincia->prv_cod->setDbValue($rs->fields('prv_cod'));
		$provincia->prv_nom->setDbValue($rs->fields('prv_nom'));
		$provincia->prv_pob->setDbValue($rs->fields('prv_pob'));
		$provincia->prv_hom->setDbValue($rs->fields('prv_hom'));
		$provincia->prv_muj->setDbValue($rs->fields('prv_muj'));
		$provincia->prv_viv->setDbValue($rs->fields('prv_viv'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $provincia;

		// Initialize URLs
		// Call Row_Rendering event

		$provincia->Row_Rendering();

		// Common render codes for all row types
		// prv_dep_cod

		$provincia->prv_dep_cod->CellCssStyle = ""; $provincia->prv_dep_cod->CellCssClass = "";
		$provincia->prv_dep_cod->CellAttrs = array(); $provincia->prv_dep_cod->ViewAttrs = array(); $provincia->prv_dep_cod->EditAttrs = array();

		// prv_cod
		$provincia->prv_cod->CellCssStyle = ""; $provincia->prv_cod->CellCssClass = "";
		$provincia->prv_cod->CellAttrs = array(); $provincia->prv_cod->ViewAttrs = array(); $provincia->prv_cod->EditAttrs = array();

		// prv_nom
		$provincia->prv_nom->CellCssStyle = ""; $provincia->prv_nom->CellCssClass = "";
		$provincia->prv_nom->CellAttrs = array(); $provincia->prv_nom->ViewAttrs = array(); $provincia->prv_nom->EditAttrs = array();

		// prv_pob
		$provincia->prv_pob->CellCssStyle = ""; $provincia->prv_pob->CellCssClass = "";
		$provincia->prv_pob->CellAttrs = array(); $provincia->prv_pob->ViewAttrs = array(); $provincia->prv_pob->EditAttrs = array();

		// prv_hom
		$provincia->prv_hom->CellCssStyle = ""; $provincia->prv_hom->CellCssClass = "";
		$provincia->prv_hom->CellAttrs = array(); $provincia->prv_hom->ViewAttrs = array(); $provincia->prv_hom->EditAttrs = array();

		// prv_muj
		$provincia->prv_muj->CellCssStyle = ""; $provincia->prv_muj->CellCssClass = "";
		$provincia->prv_muj->CellAttrs = array(); $provincia->prv_muj->ViewAttrs = array(); $provincia->prv_muj->EditAttrs = array();

		// prv_viv
		$provincia->prv_viv->CellCssStyle = ""; $provincia->prv_viv->CellCssClass = "";
		$provincia->prv_viv->CellAttrs = array(); $provincia->prv_viv->ViewAttrs = array(); $provincia->prv_viv->EditAttrs = array();
		if ($provincia->RowType == EW_ROWTYPE_VIEW) { // View row

			// prv_dep_cod
			if (strval($provincia->prv_dep_cod->CurrentValue) <> "") {
				$sFilterWrk = "`dep_cod` = " . ew_AdjustSql($provincia->prv_dep_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `dep_nom` FROM `departamento`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$provincia->prv_dep_cod->ViewValue = $rswrk->fields('dep_nom');
					$rswrk->Close();
				} else {
					$provincia->prv_dep_cod->ViewValue = $provincia->prv_dep_cod->CurrentValue;
				}
			} else {
				$provincia->prv_dep_cod->ViewValue = NULL;
			}
			$provincia->prv_dep_cod->CssStyle = "";
			$provincia->prv_dep_cod->CssClass = "";
			$provincia->prv_dep_cod->ViewCustomAttributes = "";

			// prv_cod
			$provincia->prv_cod->ViewValue = $provincia->prv_cod->CurrentValue;
			$provincia->prv_cod->CssStyle = "";
			$provincia->prv_cod->CssClass = "";
			$provincia->prv_cod->ViewCustomAttributes = "";

			// prv_nom
			$provincia->prv_nom->ViewValue = $provincia->prv_nom->CurrentValue;
			$provincia->prv_nom->CssStyle = "";
			$provincia->prv_nom->CssClass = "";
			$provincia->prv_nom->ViewCustomAttributes = "";

			// prv_pob
			$provincia->prv_pob->ViewValue = $provincia->prv_pob->CurrentValue;
			$provincia->prv_pob->CssStyle = "";
			$provincia->prv_pob->CssClass = "";
			$provincia->prv_pob->ViewCustomAttributes = "";

			// prv_hom
			$provincia->prv_hom->ViewValue = $provincia->prv_hom->CurrentValue;
			$provincia->prv_hom->CssStyle = "";
			$provincia->prv_hom->CssClass = "";
			$provincia->prv_hom->ViewCustomAttributes = "";

			// prv_muj
			$provincia->prv_muj->ViewValue = $provincia->prv_muj->CurrentValue;
			$provincia->prv_muj->CssStyle = "";
			$provincia->prv_muj->CssClass = "";
			$provincia->prv_muj->ViewCustomAttributes = "";

			// prv_viv
			$provincia->prv_viv->ViewValue = $provincia->prv_viv->CurrentValue;
			$provincia->prv_viv->CssStyle = "";
			$provincia->prv_viv->CssClass = "";
			$provincia->prv_viv->ViewCustomAttributes = "";

			// prv_dep_cod
			$provincia->prv_dep_cod->HrefValue = "";
			$provincia->prv_dep_cod->TooltipValue = "";

			// prv_cod
			$provincia->prv_cod->HrefValue = "";
			$provincia->prv_cod->TooltipValue = "";

			// prv_nom
			$provincia->prv_nom->HrefValue = "";
			$provincia->prv_nom->TooltipValue = "";

			// prv_pob
			$provincia->prv_pob->HrefValue = "";
			$provincia->prv_pob->TooltipValue = "";

			// prv_hom
			$provincia->prv_hom->HrefValue = "";
			$provincia->prv_hom->TooltipValue = "";

			// prv_muj
			$provincia->prv_muj->HrefValue = "";
			$provincia->prv_muj->TooltipValue = "";

			// prv_viv
			$provincia->prv_viv->HrefValue = "";
			$provincia->prv_viv->TooltipValue = "";
		} elseif ($provincia->RowType == EW_ROWTYPE_ADD) { // Add row

			// prv_dep_cod
			$provincia->prv_dep_cod->EditCustomAttributes = "";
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
			$provincia->prv_dep_cod->EditValue = $arwrk;

			// prv_cod
			$provincia->prv_cod->EditCustomAttributes = "";
			$provincia->prv_cod->EditValue = ew_HtmlEncode($provincia->prv_cod->CurrentValue);

			// prv_nom
			$provincia->prv_nom->EditCustomAttributes = "";
			$provincia->prv_nom->EditValue = ew_HtmlEncode($provincia->prv_nom->CurrentValue);

			// prv_pob
			$provincia->prv_pob->EditCustomAttributes = "";
			$provincia->prv_pob->EditValue = ew_HtmlEncode($provincia->prv_pob->CurrentValue);

			// prv_hom
			$provincia->prv_hom->EditCustomAttributes = "";
			$provincia->prv_hom->EditValue = ew_HtmlEncode($provincia->prv_hom->CurrentValue);

			// prv_muj
			$provincia->prv_muj->EditCustomAttributes = "";
			$provincia->prv_muj->EditValue = ew_HtmlEncode($provincia->prv_muj->CurrentValue);

			// prv_viv
			$provincia->prv_viv->EditCustomAttributes = "";
			$provincia->prv_viv->EditValue = ew_HtmlEncode($provincia->prv_viv->CurrentValue);
		}

		// Call Row Rendered event
		if ($provincia->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$provincia->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $provincia;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($provincia->prv_dep_cod->FormValue) && $provincia->prv_dep_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $provincia->prv_dep_cod->FldCaption();
		}
		if (!is_null($provincia->prv_cod->FormValue) && $provincia->prv_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $provincia->prv_cod->FldCaption();
		}
		if (!ew_CheckInteger($provincia->prv_pob->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $provincia->prv_pob->FldErrMsg();
		}
		if (!ew_CheckInteger($provincia->prv_hom->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $provincia->prv_hom->FldErrMsg();
		}
		if (!ew_CheckInteger($provincia->prv_muj->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $provincia->prv_muj->FldErrMsg();
		}
		if (!ew_CheckInteger($provincia->prv_viv->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $provincia->prv_viv->FldErrMsg();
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
		global $conn, $Language, $Security, $provincia;

		// Check if key value entered
		if ($provincia->prv_dep_cod->CurrentValue == "") {
			$this->setMessage($Language->Phrase("InvalidKeyValue"));
			return FALSE;
		}

		// Check if key value entered
		if ($provincia->prv_cod->CurrentValue == "") {
			$this->setMessage($Language->Phrase("InvalidKeyValue"));
			return FALSE;
		}

		// Check for duplicate key
		$bCheckKey = TRUE;
		$sFilter = $provincia->KeyFilter();
		if ($bCheckKey) {
			$rsChk = $provincia->LoadRs($sFilter);
			if ($rsChk && !$rsChk->EOF) {
				$sKeyErrMsg = str_replace("%f", $sFilter, $Language->Phrase("DupKey"));
				$this->setMessage($sKeyErrMsg);
				$rsChk->Close();
				return FALSE;
			}
		}
		$rsnew = array();

		// prv_dep_cod
		$provincia->prv_dep_cod->SetDbValueDef($rsnew, $provincia->prv_dep_cod->CurrentValue, 0, FALSE);

		// prv_cod
		$provincia->prv_cod->SetDbValueDef($rsnew, $provincia->prv_cod->CurrentValue, "", FALSE);

		// prv_nom
		$provincia->prv_nom->SetDbValueDef($rsnew, $provincia->prv_nom->CurrentValue, NULL, FALSE);

		// prv_pob
		$provincia->prv_pob->SetDbValueDef($rsnew, $provincia->prv_pob->CurrentValue, NULL, FALSE);

		// prv_hom
		$provincia->prv_hom->SetDbValueDef($rsnew, $provincia->prv_hom->CurrentValue, NULL, FALSE);

		// prv_muj
		$provincia->prv_muj->SetDbValueDef($rsnew, $provincia->prv_muj->CurrentValue, NULL, FALSE);

		// prv_viv
		$provincia->prv_viv->SetDbValueDef($rsnew, $provincia->prv_viv->CurrentValue, NULL, FALSE);

		// Call Row Inserting event
		$bInsertRow = $provincia->Row_Inserting($rsnew);
		if ($bInsertRow) {
			$conn->raiseErrorFn = 'ew_ErrorFn';
			$AddRow = $conn->Execute($provincia->InsertSQL($rsnew));
			$conn->raiseErrorFn = '';
		} else {
			if ($provincia->CancelMessage <> "") {
				$this->setMessage($provincia->CancelMessage);
				$provincia->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("InsertCancelled"));
			}
			$AddRow = FALSE;
		}
		if ($AddRow) {

			// Call Row Inserted event
			$provincia->Row_Inserted($rsnew);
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
