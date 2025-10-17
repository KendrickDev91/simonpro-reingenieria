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
$municipio_delete = new cmunicipio_delete();
$Page =& $municipio_delete;

// Page init
$municipio_delete->Page_Init();

// Page main
$municipio_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var municipio_delete = new ew_Page("municipio_delete");

// page properties
municipio_delete.PageID = "delete"; // page ID
municipio_delete.FormID = "fmunicipiodelete"; // form ID
var EW_PAGE_ID = municipio_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
municipio_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
municipio_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
municipio_delete.ValidateRequired = false; // no JavaScript validation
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
<?php

// Load records for display
if ($rs = $municipio_delete->LoadRecordset())
	$municipio_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($municipio_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$municipio_delete->Page_Terminate("municipiolist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $municipio->TableCaption() ?><br><br>
<a href="<?php echo $municipio->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$municipio_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="municipio">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($municipio_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $municipio->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $municipio->mun_dep_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $municipio->mun_prv_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $municipio->mun_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $municipio->mun_nom->FldCaption() ?></td>
		<td valign="top"><?php echo $municipio->mun_pob->FldCaption() ?></td>
		<td valign="top"><?php echo $municipio->mun_hom->FldCaption() ?></td>
		<td valign="top"><?php echo $municipio->mun_muj->FldCaption() ?></td>
		<td valign="top"><?php echo $municipio->mun_viv->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$municipio_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$municipio_delete->lRecCnt++;

	// Set row properties
	$municipio->CssClass = "";
	$municipio->CssStyle = "";
	$municipio->RowAttrs = array();
	$municipio->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$municipio_delete->LoadRowValues($rs);

	// Render row
	$municipio_delete->RenderRow();
?>
	<tr<?php echo $municipio->RowAttributes() ?>>
		<td<?php echo $municipio->mun_dep_cod->CellAttributes() ?>>
<div<?php echo $municipio->mun_dep_cod->ViewAttributes() ?>><?php echo $municipio->mun_dep_cod->ListViewValue() ?></div></td>
		<td<?php echo $municipio->mun_prv_cod->CellAttributes() ?>>
<div<?php echo $municipio->mun_prv_cod->ViewAttributes() ?>><?php echo $municipio->mun_prv_cod->ListViewValue() ?></div></td>
		<td<?php echo $municipio->mun_cod->CellAttributes() ?>>
<div<?php echo $municipio->mun_cod->ViewAttributes() ?>><?php echo $municipio->mun_cod->ListViewValue() ?></div></td>
		<td<?php echo $municipio->mun_nom->CellAttributes() ?>>
<div<?php echo $municipio->mun_nom->ViewAttributes() ?>><?php echo $municipio->mun_nom->ListViewValue() ?></div></td>
		<td<?php echo $municipio->mun_pob->CellAttributes() ?>>
<div<?php echo $municipio->mun_pob->ViewAttributes() ?>><?php echo $municipio->mun_pob->ListViewValue() ?></div></td>
		<td<?php echo $municipio->mun_hom->CellAttributes() ?>>
<div<?php echo $municipio->mun_hom->ViewAttributes() ?>><?php echo $municipio->mun_hom->ListViewValue() ?></div></td>
		<td<?php echo $municipio->mun_muj->CellAttributes() ?>>
<div<?php echo $municipio->mun_muj->ViewAttributes() ?>><?php echo $municipio->mun_muj->ListViewValue() ?></div></td>
		<td<?php echo $municipio->mun_viv->CellAttributes() ?>>
<div<?php echo $municipio->mun_viv->ViewAttributes() ?>><?php echo $municipio->mun_viv->ListViewValue() ?></div></td>
	</tr>
<?php
	$rs->MoveNext();
}
$rs->Close();
?>
</tbody>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="Action" id="Action" value="<?php echo ew_BtnCaption($Language->Phrase("DeleteBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$municipio_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class cmunicipio_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'municipio';

	// Page object name
	var $PageObjName = 'municipio_delete';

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
	function cmunicipio_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (municipio)
		$GLOBALS["municipio"] = new cmunicipio();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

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
	var $lTotalRecs = 0;
	var $lRecCnt;
	var $arRecKeys = array();

	//
	// Page main
	//
	function Page_Main() {
		global $Language, $municipio;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["mun_dep_cod"] <> "") {
			$municipio->mun_dep_cod->setQueryStringValue($_GET["mun_dep_cod"]);
			if (!is_numeric($municipio->mun_dep_cod->QueryStringValue))
				$this->Page_Terminate("municipiolist.php"); // Prevent SQL injection, exit
			$sKey .= $municipio->mun_dep_cod->QueryStringValue;
		} else {
			$bSingleDelete = FALSE;
		}
		if (@$_GET["mun_prv_cod"] <> "") {
			$municipio->mun_prv_cod->setQueryStringValue($_GET["mun_prv_cod"]);
			if ($sKey <> "") $sKey .= EW_COMPOSITE_KEY_SEPARATOR;
			$sKey .= $municipio->mun_prv_cod->QueryStringValue;
		} else {
			$bSingleDelete = FALSE;
		}
		if (@$_GET["mun_cod"] <> "") {
			$municipio->mun_cod->setQueryStringValue($_GET["mun_cod"]);
			if ($sKey <> "") $sKey .= EW_COMPOSITE_KEY_SEPARATOR;
			$sKey .= $municipio->mun_cod->QueryStringValue;
		} else {
			$bSingleDelete = FALSE;
		}
		if ($bSingleDelete) {
			$nKeySelected = 1; // Set up key selected count
			$this->arRecKeys[0] = $sKey;
		} else {
			if (isset($_POST["key_m"])) { // Key in form
				$nKeySelected = count($_POST["key_m"]); // Set up key selected count
				$this->arRecKeys = ew_StripSlashes($_POST["key_m"]);
			}
		}
		if ($nKeySelected <= 0)
			$this->Page_Terminate("municipiolist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";
			$arKeyFlds = explode(EW_COMPOSITE_KEY_SEPARATOR, trim($sKey)); // Split key by separator
			if (count($arKeyFlds) <> 3)
				$this->Page_Terminate($municipio->getReturnUrl()); // Invalid key, exit

			// Set up key field
			$sKeyFld = $arKeyFlds[0];
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("municipiolist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`mun_dep_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";

			// Set up key field
			$sKeyFld = $arKeyFlds[1];
			$sFilter .= "`mun_prv_cod`='" . ew_AdjustSql($sKeyFld) . "' AND ";

			// Set up key field
			$sKeyFld = $arKeyFlds[2];
			$sFilter .= "`mun_cod`='" . ew_AdjustSql($sKeyFld) . "' AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in municipio class, municipioinfo.php

		$municipio->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$municipio->CurrentAction = $_POST["a_delete"];
		} else {
			$municipio->CurrentAction = "I"; // Display record
		}
		switch ($municipio->CurrentAction) {
			case "D": // Delete
				$municipio->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($municipio->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $municipio;
		$DeleteRows = TRUE;
		$sWrkFilter = $municipio->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in municipio class, municipioinfo.php

		$municipio->CurrentFilter = $sWrkFilter;
		$sSql = $municipio->SQL();
		$conn->raiseErrorFn = 'ew_ErrorFn';
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE) {
			return FALSE;
		} elseif ($rs->EOF) {
			$this->setMessage($Language->Phrase("NoRecord")); // No record found
			$rs->Close();
			return FALSE;
		}
		$conn->BeginTrans();

		// Clone old rows
		$rsold = ($rs) ? $rs->GetRows() : array();
		if ($rs)
			$rs->Close();

		// Call row deleting event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$DeleteRows = $municipio->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['mun_dep_cod'];
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['mun_prv_cod'];
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['mun_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($municipio->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($municipio->CancelMessage <> "") {
				$this->setMessage($municipio->CancelMessage);
				$municipio->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("DeleteCancelled"));
			}
		}
		if ($DeleteRows) {
			$conn->CommitTrans(); // Commit the changes
		} else {
			$conn->RollbackTrans(); // Rollback changes
		}

		// Call Row Deleted event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$municipio->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $municipio;

		// Call Recordset Selecting event
		$municipio->Recordset_Selecting($municipio->CurrentFilter);

		// Load List page SQL
		$sSql = $municipio->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$municipio->Recordset_Selected($rs);
		return $rs;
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
		}

		// Call Row Rendered event
		if ($municipio->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$municipio->Row_Rendered();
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
}
?>
