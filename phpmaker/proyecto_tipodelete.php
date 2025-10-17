<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "proyecto_tipoinfo.php" ?>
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
$proyecto_tipo_delete = new cproyecto_tipo_delete();
$Page =& $proyecto_tipo_delete;

// Page init
$proyecto_tipo_delete->Page_Init();

// Page main
$proyecto_tipo_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var proyecto_tipo_delete = new ew_Page("proyecto_tipo_delete");

// page properties
proyecto_tipo_delete.PageID = "delete"; // page ID
proyecto_tipo_delete.FormID = "fproyecto_tipodelete"; // form ID
var EW_PAGE_ID = proyecto_tipo_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
proyecto_tipo_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
proyecto_tipo_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
proyecto_tipo_delete.ValidateRequired = false; // no JavaScript validation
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
if ($rs = $proyecto_tipo_delete->LoadRecordset())
	$proyecto_tipo_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($proyecto_tipo_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$proyecto_tipo_delete->Page_Terminate("proyecto_tipolist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $proyecto_tipo->TableCaption() ?><br><br>
<a href="<?php echo $proyecto_tipo->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$proyecto_tipo_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="proyecto_tipo">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($proyecto_tipo_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $proyecto_tipo->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $proyecto_tipo->pti_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $proyecto_tipo->pti_nom->FldCaption() ?></td>
		<td valign="top"><?php echo $proyecto_tipo->pti_cmp_cod->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$proyecto_tipo_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$proyecto_tipo_delete->lRecCnt++;

	// Set row properties
	$proyecto_tipo->CssClass = "";
	$proyecto_tipo->CssStyle = "";
	$proyecto_tipo->RowAttrs = array();
	$proyecto_tipo->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$proyecto_tipo_delete->LoadRowValues($rs);

	// Render row
	$proyecto_tipo_delete->RenderRow();
?>
	<tr<?php echo $proyecto_tipo->RowAttributes() ?>>
		<td<?php echo $proyecto_tipo->pti_cod->CellAttributes() ?>>
<div<?php echo $proyecto_tipo->pti_cod->ViewAttributes() ?>><?php echo $proyecto_tipo->pti_cod->ListViewValue() ?></div></td>
		<td<?php echo $proyecto_tipo->pti_nom->CellAttributes() ?>>
<div<?php echo $proyecto_tipo->pti_nom->ViewAttributes() ?>><?php echo $proyecto_tipo->pti_nom->ListViewValue() ?></div></td>
		<td<?php echo $proyecto_tipo->pti_cmp_cod->CellAttributes() ?>>
<div<?php echo $proyecto_tipo->pti_cmp_cod->ViewAttributes() ?>><?php echo $proyecto_tipo->pti_cmp_cod->ListViewValue() ?></div></td>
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
$proyecto_tipo_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class cproyecto_tipo_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'proyecto_tipo';

	// Page object name
	var $PageObjName = 'proyecto_tipo_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $proyecto_tipo;
		if ($proyecto_tipo->UseTokenInUrl) $PageUrl .= "t=" . $proyecto_tipo->TableVar . "&"; // Add page token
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
		global $objForm, $proyecto_tipo;
		if ($proyecto_tipo->UseTokenInUrl) {
			if ($objForm)
				return ($proyecto_tipo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($proyecto_tipo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cproyecto_tipo_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (proyecto_tipo)
		$GLOBALS["proyecto_tipo"] = new cproyecto_tipo();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'proyecto_tipo', TRUE);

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
		global $proyecto_tipo;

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
		global $Language, $proyecto_tipo;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["pti_cod"] <> "") {
			$proyecto_tipo->pti_cod->setQueryStringValue($_GET["pti_cod"]);
			if (!is_numeric($proyecto_tipo->pti_cod->QueryStringValue))
				$this->Page_Terminate("proyecto_tipolist.php"); // Prevent SQL injection, exit
			$sKey .= $proyecto_tipo->pti_cod->QueryStringValue;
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
			$this->Page_Terminate("proyecto_tipolist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";

			// Set up key field
			$sKeyFld = $sKey;
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("proyecto_tipolist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`pti_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in proyecto_tipo class, proyecto_tipoinfo.php

		$proyecto_tipo->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$proyecto_tipo->CurrentAction = $_POST["a_delete"];
		} else {
			$proyecto_tipo->CurrentAction = "I"; // Display record
		}
		switch ($proyecto_tipo->CurrentAction) {
			case "D": // Delete
				$proyecto_tipo->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($proyecto_tipo->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $proyecto_tipo;
		$DeleteRows = TRUE;
		$sWrkFilter = $proyecto_tipo->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in proyecto_tipo class, proyecto_tipoinfo.php

		$proyecto_tipo->CurrentFilter = $sWrkFilter;
		$sSql = $proyecto_tipo->SQL();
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
				$DeleteRows = $proyecto_tipo->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['pti_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($proyecto_tipo->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($proyecto_tipo->CancelMessage <> "") {
				$this->setMessage($proyecto_tipo->CancelMessage);
				$proyecto_tipo->CancelMessage = "";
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
				$proyecto_tipo->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $proyecto_tipo;

		// Call Recordset Selecting event
		$proyecto_tipo->Recordset_Selecting($proyecto_tipo->CurrentFilter);

		// Load List page SQL
		$sSql = $proyecto_tipo->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$proyecto_tipo->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $proyecto_tipo;
		$sFilter = $proyecto_tipo->KeyFilter();

		// Call Row Selecting event
		$proyecto_tipo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$proyecto_tipo->CurrentFilter = $sFilter;
		$sSql = $proyecto_tipo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$proyecto_tipo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $proyecto_tipo;
		$proyecto_tipo->pti_cod->setDbValue($rs->fields('pti_cod'));
		$proyecto_tipo->pti_nom->setDbValue($rs->fields('pti_nom'));
		$proyecto_tipo->pti_cmp_cod->setDbValue($rs->fields('pti_cmp_cod'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $proyecto_tipo;

		// Initialize URLs
		// Call Row_Rendering event

		$proyecto_tipo->Row_Rendering();

		// Common render codes for all row types
		// pti_cod

		$proyecto_tipo->pti_cod->CellCssStyle = ""; $proyecto_tipo->pti_cod->CellCssClass = "";
		$proyecto_tipo->pti_cod->CellAttrs = array(); $proyecto_tipo->pti_cod->ViewAttrs = array(); $proyecto_tipo->pti_cod->EditAttrs = array();

		// pti_nom
		$proyecto_tipo->pti_nom->CellCssStyle = ""; $proyecto_tipo->pti_nom->CellCssClass = "";
		$proyecto_tipo->pti_nom->CellAttrs = array(); $proyecto_tipo->pti_nom->ViewAttrs = array(); $proyecto_tipo->pti_nom->EditAttrs = array();

		// pti_cmp_cod
		$proyecto_tipo->pti_cmp_cod->CellCssStyle = ""; $proyecto_tipo->pti_cmp_cod->CellCssClass = "";
		$proyecto_tipo->pti_cmp_cod->CellAttrs = array(); $proyecto_tipo->pti_cmp_cod->ViewAttrs = array(); $proyecto_tipo->pti_cmp_cod->EditAttrs = array();
		if ($proyecto_tipo->RowType == EW_ROWTYPE_VIEW) { // View row

			// pti_cod
			$proyecto_tipo->pti_cod->ViewValue = $proyecto_tipo->pti_cod->CurrentValue;
			$proyecto_tipo->pti_cod->CssStyle = "";
			$proyecto_tipo->pti_cod->CssClass = "";
			$proyecto_tipo->pti_cod->ViewCustomAttributes = "";

			// pti_nom
			$proyecto_tipo->pti_nom->ViewValue = $proyecto_tipo->pti_nom->CurrentValue;
			$proyecto_tipo->pti_nom->CssStyle = "";
			$proyecto_tipo->pti_nom->CssClass = "";
			$proyecto_tipo->pti_nom->ViewCustomAttributes = "";

			// pti_cmp_cod
			if (strval($proyecto_tipo->pti_cmp_cod->CurrentValue) <> "") {
				$sFilterWrk = "`cmp_cod` = " . ew_AdjustSql($proyecto_tipo->pti_cmp_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `cmp_nom` FROM `componente`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$proyecto_tipo->pti_cmp_cod->ViewValue = $rswrk->fields('cmp_nom');
					$rswrk->Close();
				} else {
					$proyecto_tipo->pti_cmp_cod->ViewValue = $proyecto_tipo->pti_cmp_cod->CurrentValue;
				}
			} else {
				$proyecto_tipo->pti_cmp_cod->ViewValue = NULL;
			}
			$proyecto_tipo->pti_cmp_cod->CssStyle = "";
			$proyecto_tipo->pti_cmp_cod->CssClass = "";
			$proyecto_tipo->pti_cmp_cod->ViewCustomAttributes = "";

			// pti_cod
			$proyecto_tipo->pti_cod->HrefValue = "";
			$proyecto_tipo->pti_cod->TooltipValue = "";

			// pti_nom
			$proyecto_tipo->pti_nom->HrefValue = "";
			$proyecto_tipo->pti_nom->TooltipValue = "";

			// pti_cmp_cod
			$proyecto_tipo->pti_cmp_cod->HrefValue = "";
			$proyecto_tipo->pti_cmp_cod->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($proyecto_tipo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$proyecto_tipo->Row_Rendered();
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
