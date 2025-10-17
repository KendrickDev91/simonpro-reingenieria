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
$comunidad_delete = new ccomunidad_delete();
$Page =& $comunidad_delete;

// Page init
$comunidad_delete->Page_Init();

// Page main
$comunidad_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var comunidad_delete = new ew_Page("comunidad_delete");

// page properties
comunidad_delete.PageID = "delete"; // page ID
comunidad_delete.FormID = "fcomunidaddelete"; // form ID
var EW_PAGE_ID = comunidad_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
comunidad_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
comunidad_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
comunidad_delete.ValidateRequired = false; // no JavaScript validation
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
if ($rs = $comunidad_delete->LoadRecordset())
	$comunidad_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($comunidad_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$comunidad_delete->Page_Terminate("comunidadlist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $comunidad->TableCaption() ?><br><br>
<a href="<?php echo $comunidad->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$comunidad_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="comunidad">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($comunidad_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $comunidad->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $comunidad->com_dep_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $comunidad->com_prv_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $comunidad->com_mun_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $comunidad->com_cor->FldCaption() ?></td>
		<td valign="top"><?php echo $comunidad->com_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $comunidad->com_nom->FldCaption() ?></td>
		<td valign="top"><?php echo $comunidad->com_clo->FldCaption() ?></td>
		<td valign="top"><?php echo $comunidad->com_pob->FldCaption() ?></td>
		<td valign="top"><?php echo $comunidad->com_hom->FldCaption() ?></td>
		<td valign="top"><?php echo $comunidad->com_muj->FldCaption() ?></td>
		<td valign="top"><?php echo $comunidad->com_viv->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$comunidad_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$comunidad_delete->lRecCnt++;

	// Set row properties
	$comunidad->CssClass = "";
	$comunidad->CssStyle = "";
	$comunidad->RowAttrs = array();
	$comunidad->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$comunidad_delete->LoadRowValues($rs);

	// Render row
	$comunidad_delete->RenderRow();
?>
	<tr<?php echo $comunidad->RowAttributes() ?>>
		<td<?php echo $comunidad->com_dep_cod->CellAttributes() ?>>
<div<?php echo $comunidad->com_dep_cod->ViewAttributes() ?>><?php echo $comunidad->com_dep_cod->ListViewValue() ?></div></td>
		<td<?php echo $comunidad->com_prv_cod->CellAttributes() ?>>
<div<?php echo $comunidad->com_prv_cod->ViewAttributes() ?>><?php echo $comunidad->com_prv_cod->ListViewValue() ?></div></td>
		<td<?php echo $comunidad->com_mun_cod->CellAttributes() ?>>
<div<?php echo $comunidad->com_mun_cod->ViewAttributes() ?>><?php echo $comunidad->com_mun_cod->ListViewValue() ?></div></td>
		<td<?php echo $comunidad->com_cor->CellAttributes() ?>>
<div<?php echo $comunidad->com_cor->ViewAttributes() ?>><?php echo $comunidad->com_cor->ListViewValue() ?></div></td>
		<td<?php echo $comunidad->com_cod->CellAttributes() ?>>
<div<?php echo $comunidad->com_cod->ViewAttributes() ?>><?php echo $comunidad->com_cod->ListViewValue() ?></div></td>
		<td<?php echo $comunidad->com_nom->CellAttributes() ?>>
<div<?php echo $comunidad->com_nom->ViewAttributes() ?>><?php echo $comunidad->com_nom->ListViewValue() ?></div></td>
		<td<?php echo $comunidad->com_clo->CellAttributes() ?>>
<div<?php echo $comunidad->com_clo->ViewAttributes() ?>><?php echo $comunidad->com_clo->ListViewValue() ?></div></td>
		<td<?php echo $comunidad->com_pob->CellAttributes() ?>>
<div<?php echo $comunidad->com_pob->ViewAttributes() ?>><?php echo $comunidad->com_pob->ListViewValue() ?></div></td>
		<td<?php echo $comunidad->com_hom->CellAttributes() ?>>
<div<?php echo $comunidad->com_hom->ViewAttributes() ?>><?php echo $comunidad->com_hom->ListViewValue() ?></div></td>
		<td<?php echo $comunidad->com_muj->CellAttributes() ?>>
<div<?php echo $comunidad->com_muj->ViewAttributes() ?>><?php echo $comunidad->com_muj->ListViewValue() ?></div></td>
		<td<?php echo $comunidad->com_viv->CellAttributes() ?>>
<div<?php echo $comunidad->com_viv->ViewAttributes() ?>><?php echo $comunidad->com_viv->ListViewValue() ?></div></td>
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
$comunidad_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class ccomunidad_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'comunidad';

	// Page object name
	var $PageObjName = 'comunidad_delete';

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
	function ccomunidad_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (comunidad)
		$GLOBALS["comunidad"] = new ccomunidad();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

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
		global $Language, $comunidad;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["com_dep_cod"] <> "") {
			$comunidad->com_dep_cod->setQueryStringValue($_GET["com_dep_cod"]);
			if (!is_numeric($comunidad->com_dep_cod->QueryStringValue))
				$this->Page_Terminate("comunidadlist.php"); // Prevent SQL injection, exit
			$sKey .= $comunidad->com_dep_cod->QueryStringValue;
		} else {
			$bSingleDelete = FALSE;
		}
		if (@$_GET["com_prv_cod"] <> "") {
			$comunidad->com_prv_cod->setQueryStringValue($_GET["com_prv_cod"]);
			if ($sKey <> "") $sKey .= EW_COMPOSITE_KEY_SEPARATOR;
			$sKey .= $comunidad->com_prv_cod->QueryStringValue;
		} else {
			$bSingleDelete = FALSE;
		}
		if (@$_GET["com_mun_cod"] <> "") {
			$comunidad->com_mun_cod->setQueryStringValue($_GET["com_mun_cod"]);
			if ($sKey <> "") $sKey .= EW_COMPOSITE_KEY_SEPARATOR;
			$sKey .= $comunidad->com_mun_cod->QueryStringValue;
		} else {
			$bSingleDelete = FALSE;
		}
		if (@$_GET["com_cod"] <> "") {
			$comunidad->com_cod->setQueryStringValue($_GET["com_cod"]);
			if ($sKey <> "") $sKey .= EW_COMPOSITE_KEY_SEPARATOR;
			$sKey .= $comunidad->com_cod->QueryStringValue;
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
			$this->Page_Terminate("comunidadlist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";
			$arKeyFlds = explode(EW_COMPOSITE_KEY_SEPARATOR, trim($sKey)); // Split key by separator
			if (count($arKeyFlds) <> 4)
				$this->Page_Terminate($comunidad->getReturnUrl()); // Invalid key, exit

			// Set up key field
			$sKeyFld = $arKeyFlds[0];
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("comunidadlist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`com_dep_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";

			// Set up key field
			$sKeyFld = $arKeyFlds[1];
			$sFilter .= "`com_prv_cod`='" . ew_AdjustSql($sKeyFld) . "' AND ";

			// Set up key field
			$sKeyFld = $arKeyFlds[2];
			$sFilter .= "`com_mun_cod`='" . ew_AdjustSql($sKeyFld) . "' AND ";

			// Set up key field
			$sKeyFld = $arKeyFlds[3];
			$sFilter .= "`com_cod`='" . ew_AdjustSql($sKeyFld) . "' AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in comunidad class, comunidadinfo.php

		$comunidad->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$comunidad->CurrentAction = $_POST["a_delete"];
		} else {
			$comunidad->CurrentAction = "I"; // Display record
		}
		switch ($comunidad->CurrentAction) {
			case "D": // Delete
				$comunidad->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($comunidad->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $comunidad;
		$DeleteRows = TRUE;
		$sWrkFilter = $comunidad->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in comunidad class, comunidadinfo.php

		$comunidad->CurrentFilter = $sWrkFilter;
		$sSql = $comunidad->SQL();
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
				$DeleteRows = $comunidad->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['com_dep_cod'];
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['com_prv_cod'];
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['com_mun_cod'];
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['com_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($comunidad->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($comunidad->CancelMessage <> "") {
				$this->setMessage($comunidad->CancelMessage);
				$comunidad->CancelMessage = "";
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
				$comunidad->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $comunidad;

		// Call Recordset Selecting event
		$comunidad->Recordset_Selecting($comunidad->CurrentFilter);

		// Load List page SQL
		$sSql = $comunidad->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$comunidad->Recordset_Selected($rs);
		return $rs;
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
		}

		// Call Row Rendered event
		if ($comunidad->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$comunidad->Row_Rendered();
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
